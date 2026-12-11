//! S-195, cure 75 — the closure of a function (first-class callable or `Closure::fromCallable` of a name) takes no class
//! scope: `call`/`bind`/`bindTo` with one warn and give null.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn c75_fn_closure_rebind_0() {
    check(r##"class U {} set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; }); $c = strlen(...); var_dump($c->call(new U, "abc")); var_dump($c->call(new U));"##, r##"[E2:Cannot rebind scope of closure created from function, this will be an error in PHP 9]NULL
[E2:Cannot rebind scope of closure created from function, this will be an error in PHP 9]NULL"##, 0);
}

#[test]
fn c75_fn_closure_rebind_1() {
    check(r##"class U {} $c = Closure::fromCallable("strtoupper"); echo json_encode(@$c->call(new U, "a")), json_encode(@$c->bindTo(new U) === null);"##, r##"nullfalse"##, 0);
}

#[test]
fn c75_fn_closure_rebind_2() {
    check(r##"class U { function mk() { return function () { return 1; }; } } function uf() { return 2; } set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; }); $c = uf(...); var_dump($c->call(new U), Closure::bind($c, null, "U"), Closure::bind($c, new U, "static") instanceof Closure, $c->bindTo(null, null) instanceof Closure); $f = function () { return 3; }; var_dump($f->call(new U), Closure::bind($f, null, U::class)());"##, r##"[E2:Cannot rebind scope of closure created from function, this will be an error in PHP 9][E2:Cannot rebind scope of closure created from function, this will be an error in PHP 9]NULL
NULL
bool(true)
bool(true)
int(3)
int(3)"##, 0);
}
