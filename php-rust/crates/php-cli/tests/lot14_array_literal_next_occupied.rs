//! S-195, lot 14: an array literal or spread that appends past PHP_INT_MAX throws the "already occupied" Error.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn oc_a() {
    check(r##"$i = PHP_INT_MAX; try { $a = [$i => 42, new stdClass]; var_dump($a); } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $a = [PHP_INT_MAX => 42, "foo"]; var_dump($a); } catch (Error $e) { echo $e->getMessage(), "\n"; } try { $a = [$i => 42, ...[1]]; var_dump($a); } catch (Error $e) { echo $e->getMessage(), "\n"; } function t($x = [PHP_INT_MAX => 42, "foo"]) { var_dump($x); } try { t(); } catch (Error $e) { echo $e->getMessage(), "\n"; }"##, r##"Error: Cannot add element to the array as the next element is already occupied
Cannot add element to the array as the next element is already occupied
Cannot add element to the array as the next element is already occupied
Cannot add element to the array as the next element is already occupied"##, 0);
}

#[test]
fn oc_b() {
    check(r##"$a = [PHP_INT_MAX - 1 => 1, 2]; var_dump($a); $b = [5 => 1, 2, "k" => 3, 4]; var_dump($b); const K = [PHP_INT_MAX => 1]; var_dump(K); class C { const X = [PHP_INT_MAX => 42, "foo"]; } try { var_dump(C::X); } catch (Error $e) { echo $e->getMessage(), "\n"; } echo "end\n";"##, r##"array(2) {
  [9223372036854775806]=>
  int(1)
  [9223372036854775807]=>
  int(2)
}
array(4) {
  [5]=>
  int(1)
  [6]=>
  int(2)
  ["k"]=>
  int(3)
  [7]=>
  int(4)
}
array(1) {
  [9223372036854775807]=>
  int(1)
}
Cannot add element to the array as the next element is already occupied
end"##, 0);
}
