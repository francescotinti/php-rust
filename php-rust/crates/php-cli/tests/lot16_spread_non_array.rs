//! S-195, lot 16: [...$x] of a non-iterable throws
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn spr_a() {
    check(r##"foreach ([5, null, "s", new stdClass, 1.5] as $v) { try { var_dump([...$v]); } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } }"##, r##"Error: Only arrays and Traversables can be unpacked, int given
Error: Only arrays and Traversables can be unpacked, null given
Error: Only arrays and Traversables can be unpacked, string given
TypeError: Only arrays and Traversables can be unpacked, stdClass given
Error: Only arrays and Traversables can be unpacked, float given"##, 0);
}

#[test]
fn spr_b() {
    check(r##"class C { static function sv($a=1,...$r){ return [$a,$r]; } } foreach ([5, null, new stdClass] as $v) { try { C::sv(...["k"=>1], ...$v); } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } try { C::sv(...["k"=>1, 5], ...$v); } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } }"##, r##"TypeError: Only arrays and Traversables can be unpacked, int given
Error: Cannot use positional argument after named argument during unpacking
TypeError: Only arrays and Traversables can be unpacked, null given
Error: Cannot use positional argument after named argument during unpacking
TypeError: Only arrays and Traversables can be unpacked, stdClass given
Error: Cannot use positional argument after named argument during unpacking"##, 0);
}
