//! S-195, lot 16: a by-reference foreach refuses a readonly property
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn fro_a() {
    check(r##"class R { public function __construct(public readonly int $a, public int $c = 3) {} function in(){ try { foreach ($this as $k => &$v) { echo "$k\n"; } } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } } } $r = new R(1); try { foreach ($r as $k => &$v) { echo "$k\n"; } } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } unset($v); $r->in(); class U { public readonly int $u; public int $z = 1; } $u = new U; foreach ($u as $k => &$v) { echo "$k\n"; $v = 5; } unset($v); var_dump($u->z);"##, r##"Error: Cannot acquire reference to readonly property R::$a
Error: Cannot acquire reference to readonly property R::$a
z
int(5)"##, 0);
}
