//! S-195, lot 23: an integer directive given a malformed quantity on the command line (`-d`) is stored as written, under
//! Zend's startup warning. Expected output = PHP 8.5.7 with the same arguments.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn run(args: &[&str]) -> String {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().args(args).output().expect("run phpr");
    String::from_utf8_lossy(&out.stdout).trim().to_string()
}

#[test]
fn malformed_quantity_warns_at_startup() {
    assert_eq!(run(&["-d", "session.gc_divisor=1MB", "-r", r##"var_dump(ini_get("session.gc_divisor"));"##]), r##"Warning: Invalid "session.gc_divisor" setting. Invalid quantity "1MB": unknown multiplier "B", interpreting as "1" for backwards compatibility in Unknown on line 0
string(3) "1MB""##);
}

#[test]
fn clean_quantity_is_silent() {
    assert_eq!(run(&["-d", "session.gc_divisor=10", "-d", "error_reporting=E_ALL", "-r", r##"var_dump(ini_get("session.gc_divisor"));"##]), r##"string(2) "10""##);
}
