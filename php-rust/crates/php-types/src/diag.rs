/// Non-fatal diagnostics raised by operators/conversions. The message is the
/// bare text; the evaluator prepends severity and appends " in <file> on line
/// <n>" (display format: main/main.c:1493).
#[derive(Debug, Clone, PartialEq, Eq)]
pub enum Diag {
    Warning(String),
    Deprecated(String),
    Notice(String),
}

impl Diag {
    /// The severity label PHP prints before the message (`main/main.c:1480`,
    /// `error_type_to_string`): e.g. `Warning`, `Deprecated`, `Notice`.
    pub fn severity(&self) -> &'static str {
        match self {
            Diag::Warning(_) => "Warning",
            Diag::Deprecated(_) => "Deprecated",
            Diag::Notice(_) => "Notice",
        }
    }

    /// The bare diagnostic text (no severity, no location).
    pub fn message(&self) -> &str {
        match self {
            Diag::Warning(m) | Diag::Deprecated(m) | Diag::Notice(m) => m,
        }
    }
}

/// Fatal (throwable) errors raised by operators, plus user `throw` (step 20).
/// Uncaught display format: Zend/zend_exceptions.c:756.
///
/// `PartialEq`/`Eq` are intentionally not derived: the [`PhpError::Thrown`]
/// payload is a [`Zval`], which is not comparable (it carries `f64`). Nothing in
/// the tree compares `PhpError` values directly.
#[derive(Debug, Clone)]
pub enum PhpError {
    /// The base `Error` class (e.g. "Call to undefined function f()").
    Error(String),
    TypeError(String),
    /// A `TypeError` whose throwable `getFile()`/`getLine()` must report the
    /// callee's *definition* site rather than the faulting op (an argument or
    /// return type error, step 14): PHP sets these to the function's declaration
    /// file/line, while the message itself names the *call* site. Carries that
    /// definition location so [`crate::Object`] synthesis can stamp it.
    TypeErrorAt { msg: String, file: Box<[u8]>, line: u32 },
    ValueError(String),
    /// Subclass of TypeError; the class name is still "ArgumentCountError".
    ArgumentCountError(String),
    DivisionByZeroError(&'static str),
    ArithmeticError(&'static str),
    /// `match` without a matching arm (a subclass of Error).
    UnhandledMatchError(String),
    /// A user-`throw`n object unwinding the stack (step 20). Carries the thrown
    /// [`Zval::Object`]; caught by a matching `catch`, otherwise rendered as an
    /// uncaught fatal. The class name / message come from the object itself, so
    /// the `class_name`/`message` accessors return sentinels for this variant.
    Thrown(crate::Zval),
    /// A hard engine fatal in Zend's *non-throwable* class (E_ERROR bail-out,
    /// e.g. "Cannot redeclare function f()"): uncatchable, skips `finally`,
    /// and renders as a plain "Fatal error: {msg} in {file} on line {line}"
    /// banner — no `Uncaught` — located at the site it carries (the offending
    /// declaration), not at the faulting op. `trace` is the live stack in
    /// `getTraceAsString` form, captured at the bail-out (frames are gone by
    /// render time): PHP 8.5 appends it under `fatal_error_backtraces`.
    FatalAt { msg: String, file: Box<[u8]>, line: u32, trace: String },
    /// `exit`/`die` terminating the script (step 46). NOT a throwable: it is
    /// uncatchable (a `catch` never sees it) but `finally` blocks still run, so
    /// it rides the `Err` channel like a throw and unwinds to the top, where
    /// `run` turns it into a clean [`Outcome`] carrying the process exit code
    /// (already normalised to `0..=255`). Any message argument was emitted to
    /// stdout before this was raised.
    Exit(u8),
}

impl PhpError {
    /// The throwable class name, for the engine-error variants. [`PhpError::Thrown`]
    /// returns a sentinel — the real class is read from the object at the render
    /// site (`Evaluator::render_fatal`), never through here.
    pub fn class_name(&self) -> &'static str {
        match self {
            PhpError::Error(_) => "Error",
            PhpError::TypeError(_) | PhpError::TypeErrorAt { .. } => "TypeError",
            PhpError::ValueError(_) => "ValueError",
            PhpError::ArgumentCountError(_) => "ArgumentCountError",
            PhpError::DivisionByZeroError(_) => "DivisionByZeroError",
            PhpError::ArithmeticError(_) => "ArithmeticError",
            PhpError::UnhandledMatchError(_) => "UnhandledMatchError",
            PhpError::Thrown(_) => "Exception",
            // Not classes: `exit` is a termination signal and a hard fatal is
            // never matched by a `catch` (see `handle_thrown`). The sentinels
            // keep the accessor total; they are never read as real class names.
            PhpError::FatalAt { .. } => "Fatal",
            PhpError::Exit(_) => "Exit",
        }
    }

    pub fn message(&self) -> &str {
        match self {
            PhpError::Error(m) => m,
            PhpError::TypeError(m) => m,
            PhpError::TypeErrorAt { msg, .. } => msg,
            PhpError::ValueError(m) => m,
            PhpError::ArgumentCountError(m) => m,
            PhpError::DivisionByZeroError(m) => m,
            PhpError::ArithmeticError(m) => m,
            PhpError::UnhandledMatchError(m) => m,
            PhpError::FatalAt { msg, .. } => msg,
            PhpError::Thrown(_) => "",
            PhpError::Exit(_) => "",
        }
    }

    /// The definition file/line a synthesized throwable must report for its
    /// `getFile()`/`getLine()`, overriding the faulting-op location. Only an
    /// argument/return [`PhpError::TypeErrorAt`] carries one.
    pub fn loc_override(&self) -> Option<(&[u8], u32)> {
        match self {
            PhpError::TypeErrorAt { file, line, .. } => Some((file, *line)),
            _ => None,
        }
    }
}

pub type Diags = Vec<Diag>;

/// S-195 p.73 — an anonymous class is NAMED `class@anonymous\0<file>:<line>$<handle>` (`get_class`, `::class`), but
/// every engine message prints it through a C string, which stops at the NUL: "class@anonymous". `None`: nothing
/// to cut. What follows the mangled tail in the message stays.
pub fn anon_scrub(msg: &str) -> Option<String> {
    const TAG: &str = "@anonymous\0";
    if !msg.contains(TAG) {
        return None;
    }
    let (mut out, mut rest) = (String::with_capacity(msg.len()), msg);
    while let Some(at) = rest.find(TAG) {
        let keep = at + TAG.len() - 1; // up to the NUL
        out.push_str(&rest[..keep]);
        let tail = &rest[keep..];
        let b = tail.as_bytes();
        // the tail ends with `:<line>$<handle>`
        let (mut end, mut i) = (tail.len(), 0);
        while let Some(p) = b[i..].iter().position(|c| *c == b'$') {
            let d = i + p;
            let digits = b[..d].iter().rev().take_while(|c| c.is_ascii_digit()).count();
            let handle = b[d + 1..].iter().take_while(|c| c.is_ascii_hexdigit()).count();
            if digits > 0 && d > digits && b[d - digits - 1] == b':' && handle > 0 {
                end = d + 1 + handle;
                break;
            }
            i = d + 1;
        }
        rest = &tail[end..];
    }
    out.push_str(rest);
    Some(out)
}
