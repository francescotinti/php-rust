//! S-195, lot 17: "use T { m as final; }" makes the imported method final
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn taf_a() {
    check(r##"trait T { public function pub() {} protected function prot() {} public final function fin() {} } class Test { use T { pub as final; prot as final; fin as protected; } } foreach (["pub", "prot", "fin"] as $m) { $r = new ReflectionMethod("Test", $m); var_dump($r->isFinal(), $r->isPublic(), $r->isProtected()); } var_dump(method_exists("Test", "final"));"##, r##"bool(true)
bool(true)
bool(false)
bool(true)
bool(false)
bool(true)
bool(true)
bool(false)
bool(true)
bool(false)"##, 0);
}

#[test]
fn taf_b() {
    check(r##"trait T { private function priv() {} } class Test { use T { priv as final; } } $r = new ReflectionMethod("Test", "priv"); var_dump($r->isFinal(), $r->isPrivate());"##, r##"Warning: Private methods cannot be final as they are never overridden by other classes in Command line code on line 1
bool(true)
bool(true)"##, 0);
}
