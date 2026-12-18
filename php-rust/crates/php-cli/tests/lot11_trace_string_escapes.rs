//! S-195, lot 11: string arguments of a trace are escaped as Zend does.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn es_a() {
    check(r##"function f(...$a){ debug_print_backtrace(); echo (new Exception)->getTraceAsString(), "\n"; } f("a\\b", "x\ny\tz\r", "caf\u{e9}", "\0\e\x7f", "0123456789abcd\\\\\\", "q'q\"q", "");"##, r##"#0 Command line code(1): f('a\\b', 'x\ny\tz\r', 'caf\xC3\xA9', '\x00\e\x7F', '0123456789abcd\\...', 'q'q"q', '')
#0 Command line code(1): f('a\\b', 'x\ny\tz\r', 'caf\xC3\xA9', '\x00\e\x7F', '0123456789abcd\\...', 'q'q"q', '')
#1 {main}"##, 0);
}
