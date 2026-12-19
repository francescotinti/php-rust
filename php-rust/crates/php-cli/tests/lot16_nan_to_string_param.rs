//! S-195, lot 16: NAN coerced to a string parameter warns
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn nan_a() {
    check(r##"set_error_handler(function($n, $s){ echo "[$n] $s\n"; return true; }); function f(string $s){ var_dump($s); } $x = sqrt(-1); f($x); f(1.5); class P { public string $p; } $o = new P; $o->p = $x; var_dump($o->p);"##, r##"[2] unexpected NAN value was coerced to string
string(3) "NAN"
string(3) "1.5"
[2] unexpected NAN value was coerced to string
string(3) "NAN""##, 0);
}
