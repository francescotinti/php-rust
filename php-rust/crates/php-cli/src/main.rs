//! `phpr` — a minimal PHP CLI SAPI over the experiment's evaluator.
//!
//! Reads a script, lowers + runs it against the builtin registry, and writes the
//! CLI-faithful stream (`Outcome::rendered`: program output with diagnostics and
//! any uncaught fatal rendered inline, as PHP's CLI emits them under
//! `display_errors=1, html_errors=0`). The process exit status mirrors PHP: the
//! `exit`/`die` code when present, `255` for an uncaught fatal, otherwise `0`.

use std::io::Write;
use std::os::unix::ffi::OsStrExt;
use std::panic::{catch_unwind, AssertUnwindSafe};
use std::process::ExitCode;

use php_builtins::registry;
use php_runtime::run_source_with_argv;

mod server;

/// The evaluator's per-request workload is allocation-bound (Zval/PhpArray
/// churn); mimalloc's sharded free lists stand in for Zend's bin/chunk ZMM.
#[cfg(not(feature = "mem-census"))]
#[global_allocator]
static GLOBAL_ALLOC: FastMi = FastMi;

/// `mimalloc::MiMalloc` sends EVERY request through `mi_malloc_aligned`
/// (~56 instructions a call under callgrind vs the plain small-block path).
/// mimalloc blocks are multiples of 8 bytes from aligned pages, so an
/// alignment ≤ 8 is always met by `mi_malloc`/`mi_realloc`; anything else
/// keeps the aligned entry points. `mi_free` is the same for both.
#[cfg(not(feature = "mem-census"))]
struct FastMi;

#[cfg(not(feature = "mem-census"))]
const PLAIN_ALIGN: usize = 8;

#[cfg(not(feature = "mem-census"))]
unsafe impl std::alloc::GlobalAlloc for FastMi {
    #[inline]
    unsafe fn alloc(&self, layout: std::alloc::Layout) -> *mut u8 {
        if layout.align() <= PLAIN_ALIGN {
            unsafe { libmimalloc_sys::mi_malloc(layout.size()) as *mut u8 }
        } else {
            unsafe { std::alloc::GlobalAlloc::alloc(&mimalloc::MiMalloc, layout) }
        }
    }
    #[inline]
    unsafe fn alloc_zeroed(&self, layout: std::alloc::Layout) -> *mut u8 {
        if layout.align() <= PLAIN_ALIGN {
            unsafe { libmimalloc_sys::mi_zalloc(layout.size()) as *mut u8 }
        } else {
            unsafe { std::alloc::GlobalAlloc::alloc_zeroed(&mimalloc::MiMalloc, layout) }
        }
    }
    #[inline]
    unsafe fn dealloc(&self, ptr: *mut u8, _layout: std::alloc::Layout) {
        unsafe { libmimalloc_sys::mi_free(ptr as *mut std::ffi::c_void) }
    }
    #[inline]
    unsafe fn realloc(&self, ptr: *mut u8, layout: std::alloc::Layout, new_size: usize) -> *mut u8 {
        if layout.align() <= PLAIN_ALIGN {
            unsafe { libmimalloc_sys::mi_realloc(ptr as *mut std::ffi::c_void, new_size) as *mut u8 }
        } else {
            unsafe { std::alloc::GlobalAlloc::realloc(&mimalloc::MiMalloc, ptr, layout, new_size) }
        }
    }
}

/// WP-60 P3: census builds meter every allocation through the global
/// allocator (the clone-delta deep-size meter, design60 P3b). Counters live
/// in `php_types::memcensus`; the wrapper stays in the binary that owns the
/// allocator choice. Never in parity/A-B builds (feature-gated like all
/// census plumbing).
#[cfg(feature = "mem-census")]
#[global_allocator]
static GLOBAL_ALLOC: CountingMi = CountingMi;

#[cfg(feature = "mem-census")]
struct CountingMi;

#[cfg(feature = "mem-census")]
unsafe impl std::alloc::GlobalAlloc for CountingMi {
    // L-71.1 (WP-71): while the run_deferred scope is active, allocations
    // route to the dedicated mimalloc heap (`scoped_alloc`) so the census
    // reports the channel's RETAINED occupancy as src=defer; mi_free is
    // heap-agnostic, so dealloc stays on the plain path.
    unsafe fn alloc(&self, layout: std::alloc::Layout) -> *mut u8 {
        php_types::memcensus::galloc_note(layout.size());
        if let Some(p) = php_types::memcensus::scoped_alloc(layout.size(), layout.align(), false) {
            return p;
        }
        std::alloc::GlobalAlloc::alloc(&mimalloc::MiMalloc, layout)
    }
    unsafe fn dealloc(&self, ptr: *mut u8, layout: std::alloc::Layout) {
        php_types::memcensus::gfree_note(layout.size());
        std::alloc::GlobalAlloc::dealloc(&mimalloc::MiMalloc, ptr, layout)
    }
    unsafe fn alloc_zeroed(&self, layout: std::alloc::Layout) -> *mut u8 {
        php_types::memcensus::galloc_note(layout.size());
        if let Some(p) = php_types::memcensus::scoped_alloc(layout.size(), layout.align(), true) {
            return p;
        }
        std::alloc::GlobalAlloc::alloc_zeroed(&mimalloc::MiMalloc, layout)
    }
    unsafe fn realloc(&self, ptr: *mut u8, layout: std::alloc::Layout, new_size: usize) -> *mut u8 {
        // S-103 (A-LE-104-1): realloc DISAGGREGATO — mai più contato come
        // alloc+free pieni (un in-place appariva churn doppio).
        php_types::memcensus::grealloc_note(layout.size(), new_size);
        if let Some(p) = php_types::memcensus::scoped_realloc(ptr, new_size, layout.align()) {
            return p;
        }
        std::alloc::GlobalAlloc::realloc(&mimalloc::MiMalloc, ptr, layout, new_size)
    }
}

/// Best-effort human text from a caught panic payload (the common `&str` /
/// `String` cases; anything else is reported opaquely).
fn panic_message(payload: &(dyn std::any::Any + Send)) -> String {
    if let Some(s) = payload.downcast_ref::<&str>() {
        (*s).to_string()
    } else if let Some(s) = payload.downcast_ref::<String>() {
        s.clone()
    } else {
        "<non-string panic payload>".to_string()
    }
}

fn main() -> ExitCode {
    php_runtime::logging::init();
    // A-PE-100-2: il modo register-lowering si sigilla QUI, prima che
    // qualunque codice PHP (putenv incluso) possa girare.
    php_runtime::seal_reg_lower_mode();
    // Leading `php`-style options before the script path. `-d key[=value]`
    // (separate or attached form) collects ini overrides — PHPUnit's
    // process-isolation runner spawns `PHP_BINARY -d k=v … <file>`.
    let mut ini_overrides: Vec<(Vec<u8>, Vec<u8>)> = Vec::new();
    let mut raw = std::env::args_os().skip(1).peekable();
    let mut path = None;
    while let Some(arg) = raw.next() {
        let bytes = arg.as_os_str().as_bytes();
        if bytes == b"-d" {
            if let Some(kv) = raw.next() {
                let kv = kv.as_os_str().as_bytes();
                let (k, v) = match kv.iter().position(|b| *b == b'=') {
                    Some(p) => (&kv[..p], &kv[p + 1..]),
                    None => (kv, &b"1"[..]),
                };
                ini_overrides.push((k.to_vec(), v.to_vec()));
            }
            continue;
        }
        if let Some(kv) = bytes.strip_prefix(b"-d") {
            if !kv.is_empty() {
                let (k, v) = match kv.iter().position(|b| *b == b'=') {
                    Some(p) => (&kv[..p], &kv[p + 1..]),
                    None => (kv, &b"1"[..]),
                };
                ini_overrides.push((k.to_vec(), v.to_vec()));
            }
            continue;
        }
        // `-n` (skip php.ini): phpr never loads one — accepted and ignored.
        if bytes == b"-n" {
            continue;
        }
        // `-S host:port [-t docroot] [router.php]`: the built-in web server.
        if bytes == b"-S" {
            let Some(addr) = raw.next() else {
                eprintln!("usage: phpr -S <addr>:<port> [-t docroot] [router.php]");
                return ExitCode::from(1);
            };
            return ExitCode::from(server::serve(&addr.to_string_lossy(), raw));
        }
        // `-f script`: explicit script-file form.
        if bytes == b"-f" {
            path = raw.next();
            break;
        }
        // `-r code`: run the code string (implicit `<?php ` prefix).
        if bytes == b"-r" {
            let Some(code) = raw.next() else {
                eprintln!("usage: phpr -r <code>");
                return ExitCode::from(1);
            };
            let mut source = b"<?php ".to_vec();
            source.extend_from_slice(code.as_os_str().as_bytes());
            let mut argv_owned: Vec<Vec<u8>> = vec![b"Standard input code".to_vec()];
            argv_owned.extend(raw.map(|a| a.as_os_str().as_bytes().to_vec()));
            return run(b"Command line code", &source, argv_owned, ini_overrides); // S-194 C3a: PHP names `-r` code so (`$argv[0]` stays "Standard input code")
        }
        path = Some(arg);
        break;
    }
    let Some(path) = path else {
        // No script argument: PHP's CLI reads the program from stdin —
        // PHPUnit's process-isolation runner pipes each test job this way.
        let mut source = Vec::new();
        use std::io::Read as _;
        if std::io::stdin().read_to_end(&mut source).is_err() || source.is_empty() {
            eprintln!("usage: phpr [-d key=value]... <script.php>");
            return ExitCode::from(1);
        }
        if source.starts_with(b"#!") {
            let end = source.iter().position(|&b| b == b'\n').map_or(source.len(), |p| p + 1);
            source.drain(..end);
        }
        let argv_owned: Vec<Vec<u8>> = vec![b"-".to_vec()];
        return run(b"Standard input code", &source, argv_owned, ini_overrides);
    };
    // `$argv` starts at the script path — the consumed options do not appear.
    let mut argv_owned: Vec<Vec<u8>> = vec![path.as_os_str().as_bytes().to_vec()];
    argv_owned.extend(raw.map(|a| a.as_os_str().as_bytes().to_vec()));

    let mut source = match std::fs::read(&path) {
        Ok(s) => s,
        Err(_) => {
            eprintln!("Could not open input file: {}", path.to_string_lossy());
            return ExitCode::from(1);
        }
    };
    // PHP's CLI SAPI skips a `#!` shebang line of the *entry* script only
    // (cli_seek_file_begin) — it is neither output nor a statement, so
    // `namespace` right after it stays "the very first statement"
    // (Composer's vendor/bin proxies rely on this). Known skew: PHP starts
    // the lexer at line 2, so diagnostics in shebang scripts report one line
    // lower here.
    if source.starts_with(b"#!") {
        let end = source.iter().position(|&b| b == b'\n').map_or(source.len(), |p| p + 1);
        source.drain(..end);
    }

    // PHP resolves the script's `__FILE__` (and getFile()/trace paths) to its
    // realpath — an absolute, symlink-resolved path — so canonicalize the invoked
    // path, falling back to it verbatim if that fails.
    let canonical = std::fs::canonicalize(&path).unwrap_or_else(|_| std::path::PathBuf::from(&path));
    let name = canonical.to_string_lossy().into_owned();
    run(name.as_bytes(), &source, argv_owned, ini_overrides)
}

/// Lower + run the program and translate the outcome into PHP's CLI exit
/// status, behind a panic boundary: a bug in the runtime (a reachable
/// `expect`, a broken VM invariant) must not abort the host with a raw Rust
/// panic — it exits 255 with a labelled stderr line, like the isolated phpt
/// worker does per test. AssertUnwindSafe is sound here because on panic we
/// discard the runtime state and exit rather than reuse it.
fn run(
    name: &[u8],
    source: &[u8],
    argv_owned: Vec<Vec<u8>>,
    ini_overrides: Vec<(Vec<u8>, Vec<u8>)>,
) -> ExitCode {
    // One-shot script process: the Vm is leaked at end of run instead of
    // recursively dropped (WP-39 fast shutdown — post-semantic, Zend-style).
    // The `-S` server path never reaches here and keeps per-request drops.
    php_runtime::vm::FAST_SHUTDOWN.store(true, std::sync::atomic::Ordering::Relaxed);
    // CLI SAPI semantics (issue #1): program output goes to fd 1 as it is produced.
    php_runtime::vm::cli_stream::STREAM_STDOUT.store(true, std::sync::atomic::Ordering::Relaxed);
    let registry = registry();
    // PHP CLI `$argv` / `$_SERVER['argv']`: element 0 is the script path, the rest
    // are the arguments after it (`phpr script.php a b` → ['script.php','a','b']).
    let argv_refs: Vec<&[u8]> = argv_owned.iter().map(|v| v.as_slice()).collect();
    let result = catch_unwind(AssertUnwindSafe(|| {
        run_source_with_argv(name, source, &registry, &argv_refs, &ini_overrides)
    }));
    match result {
        Ok(Ok(outcome)) => {
            // Only what the write-through did not already send (late diagnostics, banners).
            let tail = outcome.rendered.get(php_runtime::vm::cli_stream::sent()..).unwrap_or(&[]);
            let mut stdout = std::io::stdout().lock();
            let _ = stdout.write_all(tail);
            let _ = stdout.flush();
            match outcome.exit_code {
                Some(code) => ExitCode::from(code),
                None if outcome.fatal.is_some() => ExitCode::from(255),
                None => ExitCode::SUCCESS,
            }
        }
        Ok(Err(e)) => {
            // A non-`Fatal` lowering error (e.g. a hard parse failure) — PHP would
            // print a Parse error and exit 255. (Unresolved supertypes no longer
            // land here: they defer to run time — Zend late binding — and render
            // as the faithful uncaught `Error`.)
            eprintln!("PHP Parse error: {e}");
            ExitCode::from(255)
        }
        Err(panic) => {
            // The default panic hook has already printed the payload + location to
            // stderr (honouring RUST_BACKTRACE); add a labelled line, mirror it to
            // the log when enabled, and exit 255 instead of aborting.
            let msg = panic_message(panic.as_ref());
            log::error!(target: "phpr::vm", "runtime panicked: {msg}");
            eprintln!("[phpr] internal error: the runtime panicked: {msg}");
            ExitCode::from(255)
        }
    }
}
