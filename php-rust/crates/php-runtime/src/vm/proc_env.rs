//! `proc_open()` process setup kept apart from `host.rs` (line cap): the
//! `$env_vars` array and the program lookup for the array command form.

use php_types::convert;
use php_types::{Diags, Key, PhpArray, Zval};
use std::ffi::OsStr;
use std::os::unix::ffi::OsStrExt;
use std::os::unix::process::CommandExt;
use std::process::Command;

/// The `Command` for an array command `[program, ...]`. A bare program name is
/// looked up in PHPR's OWN `PATH` (PHP resolves it before the child's
/// environment applies); Rust's `Command` would search the replacement
/// `$env_vars` `PATH` instead, so resolve it here and keep `argv[0]` as written.
pub(super) fn program_command(program: &[u8], env_given: bool) -> Command {
    let prog = OsStr::from_bytes(program);
    if !env_given || program.contains(&b'/') {
        return Command::new(prog);
    }
    let found = std::env::var_os("PATH").and_then(|path| {
        std::env::split_paths(&path).map(|dir| dir.join(prog)).find(|p| {
            use std::os::unix::fs::PermissionsExt;
            p.metadata().is_ok_and(|m| m.is_file() && m.permissions().mode() & 0o111 != 0)
        })
    });
    match found {
        Some(full) => {
            let mut c = Command::new(full);
            c.arg0(prog);
            c
        }
        None => Command::new(prog),
    }
}

/// Apply a non-null `$env_vars`: it REPLACES the environment. A string key is
/// `KEY=value`; an integer key passes its value through as a raw `KEY=value`
/// entry (PHP's `_php_array_to_envp`; Symfony Process builds such a list).
pub(super) fn apply_env(command: &mut Command, env: &PhpArray, diags: &mut Diags) {
    command.env_clear();
    for (k, v) in env.iter() {
        let val = convert::to_zstr_cast(&v.deref_clone(), diags);
        match k {
            Key::Str(s) => {
                command.env(OsStr::from_bytes(s.as_bytes()), OsStr::from_bytes(val.as_bytes()));
            }
            Key::Int(_) => {
                let raw = val.as_bytes();
                if let Some(eq) = raw.iter().position(|&b| b == b'=') {
                    command.env(OsStr::from_bytes(&raw[..eq]), OsStr::from_bytes(&raw[eq + 1..]));
                }
            }
        }
    }
}

/// Whether the call passed an `$env_vars` array (argument #5).
pub(super) fn env_given(args: &[Zval]) -> bool {
    matches!(args.get(4).map(|v| v.deref_clone()), Some(Zval::Array(_)))
}
