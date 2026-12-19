//! S-195, lot 17: serialize() of a Closure or a Generator throws Exception, unserialize() refuses both
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn scg_a() {
    check(r##"try { serialize(function () {}); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { serialize([1, (function () { yield 1; })()]); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"Exception: Serialization of 'Closure' is not allowed
Exception: Serialization of 'Generator' is not allowed"##, 0);
}

#[test]
fn scg_b() {
    check(r##"try { var_dump(unserialize('O:9:"Generator":0:{}')); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { var_dump(unserialize('O:7:"Closure":0:{}')); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"Exception: Unserialization of 'Generator' is not allowed
Exception: Unserialization of 'Closure' is not allowed"##, 0);
}

#[test]
fn scg_c() {
    check(r##"class H { public $f; } $h = new H; $h->f = fn() => 1; try { serialize($h); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"Exception: Serialization of 'Closure' is not allowed"##, 0);
}
