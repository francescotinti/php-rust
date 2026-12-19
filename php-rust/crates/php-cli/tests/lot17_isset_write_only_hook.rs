//! S-195, lot 17: isset() of a write-only hooked property throws
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn iwo_a() {
    check(r##"class T { public $prop { set { echo "set\n"; } } } $t = new T; try { var_dump(isset($t->prop)); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"Error: Property T::$prop is write-only"##, 0);
}

#[test]
fn iwo_b() {
    check(r##"class T { public $prop { set { echo "set\n"; } } public $both { get => 1; set { } } } $t = new T; $n = "prop"; try { var_dump(isset($t->$n)); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } var_dump(isset($t->both));"##, r##"Error: Property T::$prop is write-only
bool(true)"##, 0);
}
