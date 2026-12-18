//! S-195, lot 13: the static-property visibility Error names the class the access went through.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn sv_a() {
    check(r##"class A { private static $x=1; protected static $pr=2; } class B extends A { function bar(){ foreach ([fn() => self::$x, fn() => static::$x, fn() => B::$x, fn() => A::$x, fn() => parent::$x, function(){ self::$x = 2; }] as $f) { try { var_dump($f()); } catch (Error $e) { echo $e->getMessage(), "\n"; } } } } class D extends B {} (new B)->bar(); foreach ([fn() => B::$x, fn() => D::$x, fn() => B::$pr, fn() => A::$x] as $f) { try { var_dump($f()); } catch (Error $e) { echo $e->getMessage(), "\n"; } }"##, r##"Cannot access private property B::$x
Cannot access private property B::$x
Cannot access private property B::$x
Cannot access private property A::$x
Cannot access private property A::$x
Cannot access private property B::$x
Cannot access private property B::$x
Cannot access private property D::$x
Cannot access protected property B::$pr
Cannot access private property A::$x"##, 0);
}
