//! S-195, cure 96 — the internal classes of the Core that did not exist (attribute classes, SensitiveParameterValue)
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn c96_core_0() {
    check(r##"$v = new SensitiveParameterValue("secret"); var_dump($v); print_r($v); echo "\n"; var_dump($v->getValue());"##, r##"object(SensitiveParameterValue)#1 (0) {
}
SensitiveParameterValue Object
(
)

string(6) "secret""##, 0);
}

#[test]
fn c96_core_1() {
    check(r##"$v = new SensitiveParameterValue("s"); $c = clone $v; var_dump($c->getValue(), $c == $v, $c === $v);"##, r##"string(1) "s"
bool(true)
bool(false)"##, 0);
}

#[test]
fn c96_core_2() {
    check(r##"$v = new SensitiveParameterValue("s"); try { $v->x = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { serialize($v); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { echo $v; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { unserialize('O:23:"SensitiveParameterValue":0:{}'); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"Error: Cannot create dynamic property SensitiveParameterValue::$x
Exception: Serialization of 'SensitiveParameterValue' is not allowed
Error: Object of class SensitiveParameterValue could not be converted to string
Exception: Unserialization of 'SensitiveParameterValue' is not allowed"##, 0);
}

#[test]
fn c96_core_3() {
    check(r##"$v = new SensitiveParameterValue([1,2]); try { $v->value = 2; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { var_dump($v->value); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } var_dump(json_encode($v), $v instanceof Stringable);"##, r##"Error: Cannot access private property SensitiveParameterValue::$value
Error: Cannot access private property SensitiveParameterValue::$value
string(2) "{}"
bool(false)"##, 0);
}

#[test]
fn c96_core_4() {
    check(r##"$d = new Deprecated("m", "1.0"); var_dump($d); try { $d->message = "x"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } $n = new NoDiscard("why"); var_dump($n); try { $n->message = "x"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } var_dump(new Override, new AllowDynamicProperties, new ReturnTypeWillChange, new SensitiveParameter, new DelayedTargetValidation);"##, r##"object(Deprecated)#1 (2) {
  ["message"]=>
  string(1) "m"
  ["since"]=>
  string(3) "1.0"
}
Error: Cannot modify readonly property Deprecated::$message
object(NoDiscard)#3 (1) {
  ["message"]=>
  string(3) "why"
}
Error: Cannot modify readonly property NoDiscard::$message
object(Override)#2 (0) {
}
object(AllowDynamicProperties)#5 (0) {
}
object(ReturnTypeWillChange)#6 (0) {
}
object(SensitiveParameter)#7 (0) {
}
object(DelayedTargetValidation)#8 (0) {
}"##, 0);
}

#[test]
fn c96_core_5() {
    check(r##"try { class X extends Deprecated {} } catch (Throwable $e) { echo $e->getMessage(); }"##, r##"
Fatal error: Class X cannot extend final class Deprecated in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn c96_core_6() {
    check(r##"#[Deprecated("gone", since: "2.0")] function f() {} f(); $r = (new ReflectionFunction("f"))->getAttributes()[0]; var_dump($r->getName(), $r->getArguments(), $r->newInstance());"##, r##"Deprecated: Function f() is deprecated since 2.0, gone in Command line code on line 1
string(10) "Deprecated"
array(2) {
  [0]=>
  string(4) "gone"
  ["since"]=>
  string(3) "2.0"
}
object(Deprecated)#1 (2) {
  ["message"]=>
  string(4) "gone"
  ["since"]=>
  string(3) "2.0"
}"##, 0);
}

#[test]
fn c96_core_7() {
    check(r##"var_dump(class_exists("Deprecated"), (new ReflectionClass("Attribute"))->isFinal(), (new ReflectionClass("SensitiveParameterValue"))->isFinal(), (new ReflectionClass("NoDiscard"))->isFinal());"##, r##"bool(true)
bool(true)
bool(true)
bool(true)"##, 0);
}

#[test]
fn c96_core_8() {
    check(r##"#[AllowDynamicProperties] class D1 {} $d = new D1; $d->x = 1; class B1 { #[ReturnTypeWillChange] function count() { return 1; } } class P1 { function m() {} } class Q1 extends P1 { #[Override] function m() { return 5; } } var_dump($d, (new Q1)->m(), (new ReflectionMethod("Q1", "m"))->getAttributes()[0]->newInstance());"##, r##"object(D1)#1 (1) {
  ["x"]=>
  int(1)
}
int(5)
object(Override)#2 (0) {
}"##, 0);
}

#[test]
fn c96_core_9() {
    check(r##"class NN { #[NoDiscard("use it")] function f(): int { return 1; } } (new NN)->f(); $a = (new ReflectionMethod("NN", "f"))->getAttributes()[0]; var_dump($a->newInstance()->message);"##, r##"Warning: The return value of method NN::f() should either be used or intentionally ignored by casting it as (void), use it in Command line code on line 1
string(6) "use it""##, 0);
}

#[test]
fn c96_core_10() {
    check(r##"class Y extends Attribute {}"##, r##"
Fatal error: Class Y cannot extend final class Attribute in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}
