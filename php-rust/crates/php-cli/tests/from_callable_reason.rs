//! S-195, cure 76 — a written-out `Closure::fromCallable` says why it refuses, in the words of Zend
//! (`Failed to create closure from callable: <reason>`).
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn c76_from_callable_reason_0() {
    check(r##"class P { private function pv() {} protected function pt() {} static function st() { return "st"; } function im() { return "im"; } function mk($c) { return Closure::fromCallable($c); } } abstract class Ab { abstract function am(); static function mk() { return Closure::fromCallable("Ab::am"); } } function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(fn() => Closure::fromCallable(true)); t(fn() => (new P)->mk(true)); t(fn() => Closure::fromCallable(1)); t(fn() => (new P)->mk(1)); t(fn() => Closure::fromCallable(null)); t(fn() => (new P)->mk(null)); t(fn() => Closure::fromCallable(1.5)); t(fn() => (new P)->mk(1.5)); t(fn() => Closure::fromCallable([])); t(fn() => (new P)->mk([]));"##, r##"TypeError: Failed to create closure from callable: no array or string given
TypeError: Failed to create closure from callable: no array or string given
TypeError: Failed to create closure from callable: no array or string given
TypeError: Failed to create closure from callable: no array or string given
TypeError: Failed to create closure from callable: no array or string given
TypeError: Failed to create closure from callable: no array or string given
TypeError: Failed to create closure from callable: no array or string given
TypeError: Failed to create closure from callable: no array or string given
TypeError: Failed to create closure from callable: array callback must have exactly two members
TypeError: Failed to create closure from callable: array callback must have exactly two members"##, 0);
}

#[test]
fn c76_from_callable_reason_1() {
    check(r##"class P { private function pv() {} protected function pt() {} static function st() { return "st"; } function im() { return "im"; } function mk($c) { return Closure::fromCallable($c); } } abstract class Ab { abstract function am(); static function mk() { return Closure::fromCallable("Ab::am"); } } function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(fn() => Closure::fromCallable([1])); t(fn() => (new P)->mk([1])); t(fn() => Closure::fromCallable([1, 2, 3])); t(fn() => (new P)->mk([1, 2, 3])); t(fn() => Closure::fromCallable(["P"])); t(fn() => (new P)->mk(["P"])); t(fn() => Closure::fromCallable(["P", 1])); t(fn() => (new P)->mk(["P", 1])); t(fn() => Closure::fromCallable([1, "st"])); t(fn() => (new P)->mk([1, "st"]));"##, r##"TypeError: Failed to create closure from callable: array callback must have exactly two members
TypeError: Failed to create closure from callable: array callback must have exactly two members
TypeError: Failed to create closure from callable: array callback must have exactly two members
TypeError: Failed to create closure from callable: array callback must have exactly two members
TypeError: Failed to create closure from callable: array callback must have exactly two members
TypeError: Failed to create closure from callable: array callback must have exactly two members
TypeError: Failed to create closure from callable: second array member is not a valid method
TypeError: Failed to create closure from callable: second array member is not a valid method
TypeError: Failed to create closure from callable: first array member is not a valid class name or object
TypeError: Failed to create closure from callable: first array member is not a valid class name or object"##, 0);
}

#[test]
fn c76_from_callable_reason_2() {
    check(r##"class P { private function pv() {} protected function pt() {} static function st() { return "st"; } function im() { return "im"; } function mk($c) { return Closure::fromCallable($c); } } abstract class Ab { abstract function am(); static function mk() { return Closure::fromCallable("Ab::am"); } } function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(fn() => Closure::fromCallable("nofn")); t(fn() => (new P)->mk("nofn")); t(fn() => Closure::fromCallable("")); t(fn() => (new P)->mk("")); t(fn() => Closure::fromCallable("P::nope")); t(fn() => (new P)->mk("P::nope")); t(fn() => Closure::fromCallable("Nope::m")); t(fn() => (new P)->mk("Nope::m")); t(fn() => Closure::fromCallable(["Nope", "m"])); t(fn() => (new P)->mk(["Nope", "m"]));"##, r##"TypeError: Failed to create closure from callable: function "nofn" not found or invalid function name
TypeError: Failed to create closure from callable: function "nofn" not found or invalid function name
TypeError: Failed to create closure from callable: function "" not found or invalid function name
TypeError: Failed to create closure from callable: function "" not found or invalid function name
TypeError: Failed to create closure from callable: class P does not have a method "nope"
TypeError: Failed to create closure from callable: class P does not have a method "nope"
TypeError: Failed to create closure from callable: class "Nope" not found
TypeError: Failed to create closure from callable: class "Nope" not found
TypeError: Failed to create closure from callable: class "Nope" not found
TypeError: Failed to create closure from callable: class "Nope" not found"##, 0);
}

#[test]
fn c76_from_callable_reason_3() {
    check(r##"class P { private function pv() {} protected function pt() {} static function st() { return "st"; } function im() { return "im"; } function mk($c) { return Closure::fromCallable($c); } } abstract class Ab { abstract function am(); static function mk() { return Closure::fromCallable("Ab::am"); } } function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(fn() => Closure::fromCallable(["P", "nope"])); t(fn() => (new P)->mk(["P", "nope"])); t(fn() => Closure::fromCallable(["P", "pv"])); t(fn() => (new P)->mk(["P", "pv"])); t(fn() => Closure::fromCallable(["P", "pt"])); t(fn() => (new P)->mk(["P", "pt"])); t(fn() => Closure::fromCallable(["P", "im"])); t(fn() => (new P)->mk(["P", "im"])); t(fn() => Closure::fromCallable([new P, "pv"])); t(fn() => (new P)->mk([new P, "pv"]));"##, r##"TypeError: Failed to create closure from callable: class P does not have a method "nope"
TypeError: Failed to create closure from callable: class P does not have a method "nope"
TypeError: Failed to create closure from callable: non-static method P::pv() cannot be called statically
Closure
TypeError: Failed to create closure from callable: non-static method P::pt() cannot be called statically
Closure
TypeError: Failed to create closure from callable: non-static method P::im() cannot be called statically
Closure
TypeError: Failed to create closure from callable: cannot access private method P::pv()
Closure"##, 0);
}

#[test]
fn c76_from_callable_reason_4() {
    check(r##"class P { private function pv() {} protected function pt() {} static function st() { return "st"; } function im() { return "im"; } function mk($c) { return Closure::fromCallable($c); } } abstract class Ab { abstract function am(); static function mk() { return Closure::fromCallable("Ab::am"); } } function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(fn() => Closure::fromCallable([new P, "nope"])); t(fn() => (new P)->mk([new P, "nope"])); t(fn() => Closure::fromCallable("P::im")); t(fn() => (new P)->mk("P::im")); t(fn() => Closure::fromCallable("P::pv")); t(fn() => (new P)->mk("P::pv")); t(fn() => Closure::fromCallable("::x")); t(fn() => (new P)->mk("::x")); t(fn() => Closure::fromCallable("P::")); t(fn() => (new P)->mk("P::"));"##, r##"TypeError: Failed to create closure from callable: class P does not have a method "nope"
TypeError: Failed to create closure from callable: class P does not have a method "nope"
TypeError: Failed to create closure from callable: non-static method P::im() cannot be called statically
Closure
TypeError: Failed to create closure from callable: non-static method P::pv() cannot be called statically
Closure
TypeError: Failed to create closure from callable: invalid function name
TypeError: Failed to create closure from callable: invalid function name
TypeError: Failed to create closure from callable: class P does not have a method ""
TypeError: Failed to create closure from callable: class P does not have a method """##, 0);
}

#[test]
fn c76_from_callable_reason_5() {
    check(r##"class P { private function pv() {} protected function pt() {} static function st() { return "st"; } function im() { return "im"; } function mk($c) { return Closure::fromCallable($c); } } abstract class Ab { abstract function am(); static function mk() { return Closure::fromCallable("Ab::am"); } } function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(fn() => Closure::fromCallable(new stdClass)); t(fn() => (new P)->mk(new stdClass)); t(fn() => Closure::fromCallable("self::st")); t(fn() => (new P)->mk("self::st")); t(fn() => Closure::fromCallable(["parent", "st"])); t(fn() => (new P)->mk(["parent", "st"])); t(fn() => Closure::fromCallable("static::st")); t(fn() => (new P)->mk("static::st")); t(fn() => Closure::fromCallable([new P, "im"])); t(fn() => (new P)->mk([new P, "im"]));"##, r##"TypeError: Failed to create closure from callable: no array or string given
TypeError: Failed to create closure from callable: no array or string given
TypeError: Failed to create closure from callable: cannot access "self" when no class scope is active

Deprecated: Use of "self" in callables is deprecated in Command line code on line 1
Closure
TypeError: Failed to create closure from callable: cannot access "parent" when no class scope is active
TypeError: Failed to create closure from callable: cannot access "parent" when current class scope has no parent
TypeError: Failed to create closure from callable: cannot access "static" when no class scope is active

Deprecated: Use of "static" in callables is deprecated in Command line code on line 1
Closure
Closure
Closure"##, 0);
}

#[test]
fn c76_from_callable_reason_6() {
    check(r##"class P { private function pv() {} protected function pt() {} static function st() { return "st"; } function im() { return "im"; } function mk($c) { return Closure::fromCallable($c); } } abstract class Ab { abstract function am(); static function mk() { return Closure::fromCallable("Ab::am"); } } function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(fn() => Closure::fromCallable("P::st")); t(fn() => (new P)->mk("P::st")); t(fn() => Closure::fromCallable("strlen")); t(fn() => (new P)->mk("strlen")); t(fn() => Closure::fromCallable(new P)); t(fn() => (new P)->mk(new P)); t(fn() => Closure::fromCallable(["k" => "P", "m" => "st"])); t(fn() => (new P)->mk(["k" => "P", "m" => "st"])); t(fn() => Closure::fromCallable([[], "st"])); t(fn() => (new P)->mk([[], "st"]));"##, r##"Closure
Closure
Closure
Closure
TypeError: Failed to create closure from callable: no array or string given
TypeError: Failed to create closure from callable: no array or string given
TypeError: Failed to create closure from callable: array callback has to contain indices 0 and 1
TypeError: Failed to create closure from callable: array callback has to contain indices 0 and 1
TypeError: Failed to create closure from callable: first array member is not a valid class name or object
TypeError: Failed to create closure from callable: first array member is not a valid class name or object"##, 0);
}

#[test]
fn c76_from_callable_reason_7() {
    check(r##"class P { private function pv() {} protected function pt() {} static function st() { return "st"; } function im() { return "im"; } function mk($c) { return Closure::fromCallable($c); } } abstract class Ab { abstract function am(); static function mk() { return Closure::fromCallable("Ab::am"); } } function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(fn() => Closure::fromCallable(["P", ["st"]])); t(fn() => (new P)->mk(["P", ["st"]])); t(fn() => Closure::fromCallable("\\P::st")); t(fn() => (new P)->mk("\\P::st")); t(fn() => Closure::fromCallable("p::ST")); t(fn() => (new P)->mk("p::ST"));"##, r##"TypeError: Failed to create closure from callable: second array member is not a valid method
TypeError: Failed to create closure from callable: second array member is not a valid method
Closure
Closure
Closure
Closure"##, 0);
}
