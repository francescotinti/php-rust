//! S-195, cure 83 — the callbacks `array_udiff` and its family take last are counted and judged on entry, in order.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn c83_trailing_callbacks_0() {
    check(r##"class C { private static function priv() {} } try { array_udiff([1], [2], "nope"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_udiff([1], [2], "nope"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_udiff([1], [2], [3], [new C, "zz"]); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_udiff([1], "strcmp"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_udiff([1]); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_udiff(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_udiff("strcmp"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_udiff([1], [2], "C::priv"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_udiff([1], 5, "strcmp"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_udiff([1], [2], null); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { var_dump(array_udiff([1, 2], [2], "strcmp")); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { var_dump(array_udiff([1, 2], [2], fn($a, $b) => $a <=> $b)); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n";"##, r##"TypeError: array_udiff(): Argument #3 must be a valid callback, function "nope" not found or invalid function name
TypeError: array_udiff(): Argument #3 must be a valid callback, function "nope" not found or invalid function name
TypeError: array_udiff(): Argument #4 must be a valid callback, class C does not have a method "zz"
no error
ArgumentCountError: array_udiff() expects at least 2 arguments, 1 given
ArgumentCountError: array_udiff() expects at least 2 arguments, 0 given
ArgumentCountError: array_udiff() expects at least 2 arguments, 1 given
TypeError: array_udiff(): Argument #3 must be a valid callback, cannot access private method C::priv()
TypeError: array_udiff(): Argument #2 must be of type array, int given
TypeError: array_udiff(): Argument #3 must be a valid callback, no array or string given
array(1) {
  [0]=>
  int(1)
}
no error
array(1) {
  [0]=>
  int(1)
}
no error"##, 0);
}

#[test]
fn c83_trailing_callbacks_1() {
    check(r##"class C { private static function priv() {} } try { array_udiff_assoc([1], [2], "nope"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_udiff_assoc([1], [2], "nope"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_udiff_assoc([1], [2], [3], [new C, "zz"]); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_udiff_assoc([1], "strcmp"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_udiff_assoc([1]); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_udiff_assoc(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_udiff_assoc("strcmp"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_udiff_assoc([1], [2], "C::priv"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_udiff_assoc([1], 5, "strcmp"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_udiff_assoc([1], [2], null); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { var_dump(array_udiff_assoc([1, 2], [2], "strcmp")); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { var_dump(array_udiff_assoc([1, 2], [2], fn($a, $b) => $a <=> $b)); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n";"##, r##"TypeError: array_udiff_assoc(): Argument #3 must be a valid callback, function "nope" not found or invalid function name
TypeError: array_udiff_assoc(): Argument #3 must be a valid callback, function "nope" not found or invalid function name
TypeError: array_udiff_assoc(): Argument #4 must be a valid callback, class C does not have a method "zz"
no error
ArgumentCountError: array_udiff_assoc() expects at least 2 arguments, 1 given
ArgumentCountError: array_udiff_assoc() expects at least 2 arguments, 0 given
ArgumentCountError: array_udiff_assoc() expects at least 2 arguments, 1 given
TypeError: array_udiff_assoc(): Argument #3 must be a valid callback, cannot access private method C::priv()
TypeError: array_udiff_assoc(): Argument #2 must be of type array, int given
TypeError: array_udiff_assoc(): Argument #3 must be a valid callback, no array or string given
array(2) {
  [0]=>
  int(1)
  [1]=>
  int(2)
}
no error
array(2) {
  [0]=>
  int(1)
  [1]=>
  int(2)
}
no error"##, 0);
}

#[test]
fn c83_trailing_callbacks_2() {
    check(r##"class C { private static function priv() {} } try { array_udiff_uassoc([1], [2], "nope", "strcmp"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_udiff_uassoc([1], [2], "strcmp", "nope"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_udiff_uassoc([1], [2], [3], "strcmp", [new C, "zz"]); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_udiff_uassoc([1], "strcmp", "strcmp"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_udiff_uassoc([1]); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_udiff_uassoc(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_udiff_uassoc("strcmp", "strcmp"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_udiff_uassoc([1], [2], "strcmp", "C::priv"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_udiff_uassoc([1], 5, "strcmp", "strcmp"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_udiff_uassoc([1], [2], "strcmp", null); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { var_dump(array_udiff_uassoc([1, 2], [2], "strcmp", "strcmp")); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { var_dump(array_udiff_uassoc([1, 2], [2], fn($a, $b) => $a <=> $b, fn($a, $b) => $a <=> $b)); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n";"##, r##"TypeError: array_udiff_uassoc(): Argument #3 must be a valid callback, function "nope" not found or invalid function name
TypeError: array_udiff_uassoc(): Argument #4 must be a valid callback, function "nope" not found or invalid function name
TypeError: array_udiff_uassoc(): Argument #5 must be a valid callback, class C does not have a method "zz"
no error
ArgumentCountError: array_udiff_uassoc() expects at least 3 arguments, 1 given
ArgumentCountError: array_udiff_uassoc() expects at least 3 arguments, 0 given
ArgumentCountError: array_udiff_uassoc() expects at least 3 arguments, 2 given
TypeError: array_udiff_uassoc(): Argument #4 must be a valid callback, cannot access private method C::priv()
TypeError: array_udiff_uassoc(): Argument #2 must be of type array, int given
TypeError: array_udiff_uassoc(): Argument #4 must be a valid callback, no array or string given
array(2) {
  [0]=>
  int(1)
  [1]=>
  int(2)
}
no error
array(2) {
  [0]=>
  int(1)
  [1]=>
  int(2)
}
no error"##, 0);
}

#[test]
fn c83_trailing_callbacks_3() {
    check(r##"class C { private static function priv() {} } try { array_uintersect([1], [2], "nope"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_uintersect([1], [2], "nope"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_uintersect([1], [2], [3], [new C, "zz"]); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_uintersect([1], "strcmp"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_uintersect([1]); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_uintersect(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_uintersect("strcmp"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_uintersect([1], [2], "C::priv"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_uintersect([1], 5, "strcmp"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_uintersect([1], [2], null); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { var_dump(array_uintersect([1, 2], [2], "strcmp")); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { var_dump(array_uintersect([1, 2], [2], fn($a, $b) => $a <=> $b)); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n";"##, r##"TypeError: array_uintersect(): Argument #3 must be a valid callback, function "nope" not found or invalid function name
TypeError: array_uintersect(): Argument #3 must be a valid callback, function "nope" not found or invalid function name
TypeError: array_uintersect(): Argument #4 must be a valid callback, class C does not have a method "zz"
no error
ArgumentCountError: array_uintersect() expects at least 2 arguments, 1 given
ArgumentCountError: array_uintersect() expects at least 2 arguments, 0 given
ArgumentCountError: array_uintersect() expects at least 2 arguments, 1 given
TypeError: array_uintersect(): Argument #3 must be a valid callback, cannot access private method C::priv()
TypeError: array_uintersect(): Argument #2 must be of type array, int given
TypeError: array_uintersect(): Argument #3 must be a valid callback, no array or string given
array(1) {
  [1]=>
  int(2)
}
no error
array(1) {
  [1]=>
  int(2)
}
no error"##, 0);
}

#[test]
fn c83_trailing_callbacks_4() {
    check(r##"class C { private static function priv() {} } try { array_uintersect_assoc([1], [2], "nope"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_uintersect_assoc([1], [2], "nope"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_uintersect_assoc([1], [2], [3], [new C, "zz"]); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_uintersect_assoc([1], "strcmp"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_uintersect_assoc([1]); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_uintersect_assoc(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_uintersect_assoc("strcmp"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_uintersect_assoc([1], [2], "C::priv"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_uintersect_assoc([1], 5, "strcmp"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_uintersect_assoc([1], [2], null); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { var_dump(array_uintersect_assoc([1, 2], [2], "strcmp")); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { var_dump(array_uintersect_assoc([1, 2], [2], fn($a, $b) => $a <=> $b)); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n";"##, r##"TypeError: array_uintersect_assoc(): Argument #3 must be a valid callback, function "nope" not found or invalid function name
TypeError: array_uintersect_assoc(): Argument #3 must be a valid callback, function "nope" not found or invalid function name
TypeError: array_uintersect_assoc(): Argument #4 must be a valid callback, class C does not have a method "zz"
no error
ArgumentCountError: array_uintersect_assoc() expects at least 2 arguments, 1 given
ArgumentCountError: array_uintersect_assoc() expects at least 2 arguments, 0 given
ArgumentCountError: array_uintersect_assoc() expects at least 2 arguments, 1 given
TypeError: array_uintersect_assoc(): Argument #3 must be a valid callback, cannot access private method C::priv()
TypeError: array_uintersect_assoc(): Argument #2 must be of type array, int given
TypeError: array_uintersect_assoc(): Argument #3 must be a valid callback, no array or string given
array(0) {
}
no error
array(0) {
}
no error"##, 0);
}

#[test]
fn c83_trailing_callbacks_5() {
    check(r##"class C { private static function priv() {} } try { array_uintersect_uassoc([1], [2], "nope", "strcmp"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_uintersect_uassoc([1], [2], "strcmp", "nope"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_uintersect_uassoc([1], [2], [3], "strcmp", [new C, "zz"]); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_uintersect_uassoc([1], "strcmp", "strcmp"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_uintersect_uassoc([1]); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_uintersect_uassoc(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_uintersect_uassoc("strcmp", "strcmp"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_uintersect_uassoc([1], [2], "strcmp", "C::priv"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_uintersect_uassoc([1], 5, "strcmp", "strcmp"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_uintersect_uassoc([1], [2], "strcmp", null); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { var_dump(array_uintersect_uassoc([1, 2], [2], "strcmp", "strcmp")); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { var_dump(array_uintersect_uassoc([1, 2], [2], fn($a, $b) => $a <=> $b, fn($a, $b) => $a <=> $b)); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n";"##, r##"TypeError: array_uintersect_uassoc(): Argument #3 must be a valid callback, function "nope" not found or invalid function name
TypeError: array_uintersect_uassoc(): Argument #4 must be a valid callback, function "nope" not found or invalid function name
TypeError: array_uintersect_uassoc(): Argument #5 must be a valid callback, class C does not have a method "zz"
no error
ArgumentCountError: array_uintersect_uassoc() expects at least 3 arguments, 1 given
ArgumentCountError: array_uintersect_uassoc() expects at least 3 arguments, 0 given
ArgumentCountError: array_uintersect_uassoc() expects at least 3 arguments, 2 given
TypeError: array_uintersect_uassoc(): Argument #4 must be a valid callback, cannot access private method C::priv()
TypeError: array_uintersect_uassoc(): Argument #2 must be of type array, int given
TypeError: array_uintersect_uassoc(): Argument #4 must be a valid callback, no array or string given
array(0) {
}
no error
array(0) {
}
no error"##, 0);
}

#[test]
fn c83_trailing_callbacks_6() {
    check(r##"class C { private static function priv() {} } try { array_diff_ukey([1], [2], "nope"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_diff_ukey([1], [2], "nope"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_diff_ukey([1], [2], [3], [new C, "zz"]); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_diff_ukey([1], "strcmp"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_diff_ukey([1]); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_diff_ukey(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_diff_ukey("strcmp"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_diff_ukey([1], [2], "C::priv"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_diff_ukey([1], 5, "strcmp"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_diff_ukey([1], [2], null); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { var_dump(array_diff_ukey([1, 2], [2], "strcmp")); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { var_dump(array_diff_ukey([1, 2], [2], fn($a, $b) => $a <=> $b)); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n";"##, r##"TypeError: array_diff_ukey(): Argument #3 must be a valid callback, function "nope" not found or invalid function name
TypeError: array_diff_ukey(): Argument #3 must be a valid callback, function "nope" not found or invalid function name
TypeError: array_diff_ukey(): Argument #4 must be a valid callback, class C does not have a method "zz"
no error
ArgumentCountError: array_diff_ukey() expects at least 2 arguments, 1 given
ArgumentCountError: array_diff_ukey() expects at least 2 arguments, 0 given
ArgumentCountError: array_diff_ukey() expects at least 2 arguments, 1 given
TypeError: array_diff_ukey(): Argument #3 must be a valid callback, cannot access private method C::priv()
TypeError: array_diff_ukey(): Argument #2 must be of type array, int given
TypeError: array_diff_ukey(): Argument #3 must be a valid callback, no array or string given
array(1) {
  [1]=>
  int(2)
}
no error
array(1) {
  [1]=>
  int(2)
}
no error"##, 0);
}

#[test]
fn c83_trailing_callbacks_7() {
    check(r##"class C { private static function priv() {} } try { array_diff_uassoc([1], [2], "nope"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_diff_uassoc([1], [2], "nope"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_diff_uassoc([1], [2], [3], [new C, "zz"]); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_diff_uassoc([1], "strcmp"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_diff_uassoc([1]); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_diff_uassoc(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_diff_uassoc("strcmp"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_diff_uassoc([1], [2], "C::priv"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_diff_uassoc([1], 5, "strcmp"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_diff_uassoc([1], [2], null); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { var_dump(array_diff_uassoc([1, 2], [2], "strcmp")); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { var_dump(array_diff_uassoc([1, 2], [2], fn($a, $b) => $a <=> $b)); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n";"##, r##"TypeError: array_diff_uassoc(): Argument #3 must be a valid callback, function "nope" not found or invalid function name
TypeError: array_diff_uassoc(): Argument #3 must be a valid callback, function "nope" not found or invalid function name
TypeError: array_diff_uassoc(): Argument #4 must be a valid callback, class C does not have a method "zz"
no error
ArgumentCountError: array_diff_uassoc() expects at least 2 arguments, 1 given
ArgumentCountError: array_diff_uassoc() expects at least 2 arguments, 0 given
ArgumentCountError: array_diff_uassoc() expects at least 2 arguments, 1 given
TypeError: array_diff_uassoc(): Argument #3 must be a valid callback, cannot access private method C::priv()
TypeError: array_diff_uassoc(): Argument #2 must be of type array, int given
TypeError: array_diff_uassoc(): Argument #3 must be a valid callback, no array or string given
array(2) {
  [0]=>
  int(1)
  [1]=>
  int(2)
}
no error
array(2) {
  [0]=>
  int(1)
  [1]=>
  int(2)
}
no error"##, 0);
}

#[test]
fn c83_trailing_callbacks_8() {
    check(r##"class C { private static function priv() {} } try { array_intersect_ukey([1], [2], "nope"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_intersect_ukey([1], [2], "nope"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_intersect_ukey([1], [2], [3], [new C, "zz"]); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_intersect_ukey([1], "strcmp"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_intersect_ukey([1]); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_intersect_ukey(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_intersect_ukey("strcmp"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_intersect_ukey([1], [2], "C::priv"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_intersect_ukey([1], 5, "strcmp"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_intersect_ukey([1], [2], null); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { var_dump(array_intersect_ukey([1, 2], [2], "strcmp")); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { var_dump(array_intersect_ukey([1, 2], [2], fn($a, $b) => $a <=> $b)); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n";"##, r##"TypeError: array_intersect_ukey(): Argument #3 must be a valid callback, function "nope" not found or invalid function name
TypeError: array_intersect_ukey(): Argument #3 must be a valid callback, function "nope" not found or invalid function name
TypeError: array_intersect_ukey(): Argument #4 must be a valid callback, class C does not have a method "zz"
no error
ArgumentCountError: array_intersect_ukey() expects at least 2 arguments, 1 given
ArgumentCountError: array_intersect_ukey() expects at least 2 arguments, 0 given
ArgumentCountError: array_intersect_ukey() expects at least 2 arguments, 1 given
TypeError: array_intersect_ukey(): Argument #3 must be a valid callback, cannot access private method C::priv()
TypeError: array_intersect_ukey(): Argument #2 must be of type array, int given
TypeError: array_intersect_ukey(): Argument #3 must be a valid callback, no array or string given
array(1) {
  [0]=>
  int(1)
}
no error
array(1) {
  [0]=>
  int(1)
}
no error"##, 0);
}

#[test]
fn c83_trailing_callbacks_9() {
    check(r##"class C { private static function priv() {} } try { array_intersect_uassoc([1], [2], "nope"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_intersect_uassoc([1], [2], "nope"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_intersect_uassoc([1], [2], [3], [new C, "zz"]); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_intersect_uassoc([1], "strcmp"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_intersect_uassoc([1]); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_intersect_uassoc(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_intersect_uassoc("strcmp"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_intersect_uassoc([1], [2], "C::priv"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_intersect_uassoc([1], 5, "strcmp"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_intersect_uassoc([1], [2], null); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { var_dump(array_intersect_uassoc([1, 2], [2], "strcmp")); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { var_dump(array_intersect_uassoc([1, 2], [2], fn($a, $b) => $a <=> $b)); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n";"##, r##"TypeError: array_intersect_uassoc(): Argument #3 must be a valid callback, function "nope" not found or invalid function name
TypeError: array_intersect_uassoc(): Argument #3 must be a valid callback, function "nope" not found or invalid function name
TypeError: array_intersect_uassoc(): Argument #4 must be a valid callback, class C does not have a method "zz"
no error
ArgumentCountError: array_intersect_uassoc() expects at least 2 arguments, 1 given
ArgumentCountError: array_intersect_uassoc() expects at least 2 arguments, 0 given
ArgumentCountError: array_intersect_uassoc() expects at least 2 arguments, 1 given
TypeError: array_intersect_uassoc(): Argument #3 must be a valid callback, cannot access private method C::priv()
TypeError: array_intersect_uassoc(): Argument #2 must be of type array, int given
TypeError: array_intersect_uassoc(): Argument #3 must be a valid callback, no array or string given
array(0) {
}
no error
array(0) {
}
no error"##, 0);
}
