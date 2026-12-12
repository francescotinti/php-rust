//! S-195, cure 94 — `exit` inside the handler of `set_exception_handler` ends the script there with its code:
//! no fatal error for the original exception; shutdown functions and destructors still run.
//! Scripts run from a FILE: with `php -r` Zend does not call the user exception handler at all.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(name: &str, script: &str, expected: &str, code: i32) {
    let path = std::env::temp_dir().join(format!("phpr_c94_{}_{name}.php", std::process::id()));
    std::fs::write(&path, format!("<?php\n{script}\n")).expect("write script");
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg(&path).output().expect("run phpr");
    let _ = std::fs::remove_file(&path);
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn c94_exit_in_handler_0() {
    check("0", r##"set_exception_handler(function ($e) { echo "H\n"; exit(3); }); throw new Exception("a");"##, r##"H"##, 3);
}

#[test]
fn c94_exit_in_handler_1() {
    check("1", r##"set_exception_handler(function ($e) { echo "H\n"; exit("bye\n"); }); throw new Exception("a");"##, r##"H
bye"##, 0);
}

#[test]
fn c94_exit_in_handler_2() {
    check("2", r##"set_exception_handler(function ($e) { echo "H\n"; die; }); register_shutdown_function(function () { echo "S\n"; }); throw new Exception("a");"##, r##"H
S"##, 0);
}

#[test]
fn c94_exit_in_handler_3() {
    check("3", r##"class D { function __destruct() { echo "D\n"; } } $d = new D; set_exception_handler(function ($e) { echo "H\n"; exit(4); }); throw new Exception("a");"##, r##"H
D"##, 4);
}

#[test]
fn c94_exit_in_handler_4() {
    check("4", r##"set_exception_handler(function ($e) { echo "H\n"; exit(5); }); function f() { throw new Error("deep"); } f();"##, r##"H"##, 5);
}

#[test]
fn c94_exit_in_handler_5() {
    check("5", r##"ob_start(); echo "buffered\n"; set_exception_handler(function ($e) { echo "H\n"; exit(6); }); throw new Exception("a");"##, r##"buffered
H"##, 6);
}

#[test]
fn c94_exit_in_handler_6() {
    check("6", r##"set_exception_handler(function ($e) { echo "H1\n"; exit(2); }); register_shutdown_function(function () { throw new Exception("late"); }); echo "main\n";"##, r##"main
H1"##, 2);
}

#[test]
fn c94_exit_in_handler_7() {
    check("7", r##"set_exception_handler(function ($e) { echo "H:", $e->getMessage(), "\n"; }); throw new Exception("plain");"##, r##"H:plain"##, 0);
}
