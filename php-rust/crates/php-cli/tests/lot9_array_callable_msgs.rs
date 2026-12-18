//! S-195, lot 9: the four refusals of a malformed array callable called directly.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot9cb_cb_a() {
    check(r##"foreach ([[1 => 0, 2 => 0], [], ["a"], ["a", "b", "c"], [0 => "a", 2 => "b"], ["x" => 1, "y" => 2], [1, 2], [1.5, "x"], [new stdClass, 3], ["Nope", "b"]] as $c) { try { $c(); } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"Error: Array callback has to contain indices 0 and 1
Error: Array callback must have exactly two elements
Error: Array callback must have exactly two elements
Error: Array callback must have exactly two elements
Error: Array callback has to contain indices 0 and 1
Error: Array callback has to contain indices 0 and 1
Error: First array member is not a valid class name or object
Error: First array member is not a valid class name or object
Error: Second array member is not a valid method
Error: Class "Nope" not found"##, 0);
}

#[test]
fn lot9cb_cb_b() {
    check(r##"class K { function m($x) { return "m$x"; } static function s($x) { return "s$x"; } function __invoke($x) { return "i$x"; } } $o = new K; $c = [$o, "m"]; var_dump($c(1)); $d = ["K", "s"]; var_dump($d(2)); $e = [$o, "__invoke"]; var_dump($e(3)); $f = ["K", "K::s"]; try { var_dump($f(4)); } catch (Error $x) { echo $x->getMessage(), "\n"; } var_dump(call_user_func([$o, "m"], 5), array_map(["K", "s"], [6]));"##, r##"string(2) "m1"
string(2) "s2"
string(2) "i3"
Call to undefined method K::K::s()
string(2) "m5"
array(1) {
  [0]=>
  string(2) "s6"
}"##, 0);
}
