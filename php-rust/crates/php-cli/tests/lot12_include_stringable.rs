//! S-195, lot 12: include/require of an object calls its __toString(); without one it is the Error.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn inc_a() {
    check(r##"$f = sys_get_temp_dir() . "/lot12_inc_" . getmypid() . ".php"; file_put_contents($f, "<?php echo \"INC\\n\"; return 7;"); register_shutdown_function(function () use ($f) { @unlink($f); }); class T { public $p; function __toString(){ return $this->p; } } $a = new T; $a->p = $f; var_dump(require $a); var_dump(include $a); var_dump(require_once $a); var_dump(include_once $a);"##, r##"INC
int(7)
INC
int(7)
bool(true)
bool(true)"##, 0);
}

#[test]
fn inc_b() {
    check(r##"class N {} try { include new N; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } class X { function __toString(){ throw new Exception("boom"); } } try { include new X; } catch (Exception $e) { echo $e->getMessage(), "\n"; } var_dump(@include 5);"##, r##"Error: Object of class N could not be converted to string
boom
bool(false)"##, 0);
}
