//! S-195, lot 12: a generator key that is not int|string is refused in array and argument unpacking; the generator is closed.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn sk_a() {
    check(r##"function g(){ yield null => 0; } try { var_dump([...g()]); } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } function h(){ yield 1.5 => 0; } try { var_dump([...h()]); } catch (Error $e) { echo $e->getMessage(), "\n"; } function k(){ yield "a" => 1; yield 5 => 2; yield "7" => 3; } var_dump([...k()]);"##, r##"Error: Keys must be of type int|string during array unpacking
Keys must be of type int|string during array unpacking
array(3) {
  ["a"]=>
  int(1)
  [0]=>
  int(2)
  [1]=>
  int(3)
}"##, 0);
}

#[test]
fn sk_b() {
    check(r##"function g(){ yield null => 0; } function f(...$a){ var_dump($a); } try { f(...g()); } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } function k(){ yield "a" => 1; } f(...k()); function t(){ yield true => 0; } try { [...t()]; } catch (Error $e) { echo $e->getMessage(), "\n"; } $c = "f"; try { $c(...g()); } catch (Error $e) { echo $e->getMessage(), "\n"; } class Q { static function s(...$a){ var_dump(count($a)); } } try { Q::s(...g()); } catch (Error $e) { echo $e->getMessage(), "\n"; } Q::s(...k()); echo "end\n";"##, r##"Error: Keys must be of type int|string during argument unpacking
array(1) {
  ["a"]=>
  int(1)
}
Keys must be of type int|string during array unpacking
Keys must be of type int|string during argument unpacking
Keys must be of type int|string during argument unpacking
int(1)
end"##, 0);
}

#[test]
fn sk_c() {
    check(r##"function g(){ try { yield null => 0; } finally { echo "fin\n"; } } try { [...g()]; } catch (Error $e) { echo $e->getMessage(), "\n"; } function h(){ try { yield null => 0; } finally { throw new Exception("exception"); } } try { var_dump([...h()]); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } function r(){ try { yield 1.5 => 0; } finally { return []; } } function f(...$a){} try { f(...r()); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"fin
Keys must be of type int|string during array unpacking
Exception: exception
Error: Keys must be of type int|string during argument unpacking
end"##, 0);
}
