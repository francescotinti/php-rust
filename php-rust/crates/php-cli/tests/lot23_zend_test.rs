//! S-195, lot 23: ext/zend_test, the test-only extension of php-src, present only with `-d extension=zend_test`.
//! Expected output = what the `.phpt` files of php-src that use the extension expect (Zend/tests, checked by the corpus).
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn run(args: &[&str]) -> (String, Option<i32>) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().args(args).output().expect("run phpr");
    (String::from_utf8_lossy(&out.stdout).trim().to_string(), out.status.code())
}

fn check(script: &str, expected: &str, code: i32) {
    let (out, rc) = run(&["-d", "extension=zend_test", "-r", script]);
    assert_eq!(out, expected.trim(), "script: {script}");
    assert_eq!(rc, Some(code), "script: {script}");
}

#[test]
fn absent_without_the_switch() {
    let (out, _) = run(&["-r", r##"var_dump(class_exists("_ZendTestClass"), function_exists("zend_test_nodiscard"), defined("ZEND_CONSTANT_A"), trait_exists("_ZendTestTrait"), ini_get("zend_test.quantity_value"));"##]);
    assert_eq!(out, "bool(false)\nbool(false)\nbool(false)\nbool(false)\nbool(false)");
}

#[test]
fn enums() {
    check(r##"var_dump(ZendTestUnitEnum::Foo, zend_get_unit_enum() === ZendTestUnitEnum::Foo, ZendTestIntEnum::from(-1), ZendTestStringEnum::tryFrom("Test2"), ZendTestEnumWithInterface::Foo instanceof _ZendTestInterface);"##, r##"enum(ZendTestUnitEnum::Foo)
bool(true)
enum(ZendTestIntEnum::Baz)
enum(ZendTestStringEnum::Bar)
bool(true)"##, 0);
}

#[test]
fn class_props() {
    check(r##"$o = new _ZendTestClass; var_dump($o->intProp, _ZendTestClass::$staticIntProp, $o instanceof Stringable, $o->test(), _ZendTestClass::test(), _ZendTestClass::is_object()); try { $o->intProp = "x"; } catch (TypeError $e) { echo $e->getMessage(), "\n"; }"##, r##"int(123)
int(123)
bool(true)
string(4) "test"
string(4) "test"
int(42)
Cannot assign string to property _ZendTestClass::$intProp of type int"##, 0);
}

#[test]
fn child_throws() {
    check(r##"try { (new _ZendTestChildClass)->returnsThrowable(); } catch (Error $e) { echo get_class($e), ":", $e->getMessage(), "\n"; }"##, r##"Error:Dummy"##, 0);
}

#[test]
fn trait_use() {
    check(r##"class B { use _ZendTestTrait; } var_dump((new B)->testMethod(), trait_exists("_ZendTestTrait"));"##, r##"bool(true)
bool(true)"##, 0);
}

#[test]
fn zpp_str_or_obj() {
    check(r##"var_dump(zend_string_or_object("s"), zend_string_or_object(1), zend_string_or_object(null), zend_string_or_object_or_null(null)); try { zend_string_or_object([]); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }"##, r##"Deprecated: zend_string_or_object(): Passing null to parameter #1 ($param) of type object|string is deprecated in Command line code on line 1
string(1) "s"
string(1) "1"
string(0) ""
NULL
zend_string_or_object(): Argument #1 ($param) must be of type object|string, array given"##, 0);
}

#[test]
fn zpp_num_or_str() {
    check(r##"var_dump(zend_number_or_string("s"), zend_number_or_string(5.5), zend_number_or_string(true), zend_number_or_string_or_null(null)); try { zend_number_or_string(new stdClass); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }"##, r##"string(1) "s"
float(5.5)
int(1)
NULL
zend_number_or_string(): Argument #1 ($param) must be of type string|int|float, stdClass given"##, 0);
}

#[test]
fn zpp_iterable() {
    check(r##"try { zend_iterable("s"); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } zend_iterable([], null); echo "ok";"##, r##"zend_iterable(): Argument #1 ($arg1) must be of type Traversable|array, string given
ok"##, 0);
}

#[test]
fn quantity() {
    check(r##"var_dump(zend_test_zend_ini_parse_quantity("1K"), zend_test_zend_ini_parse_quantity("0x1F"), zend_test_zend_ini_parse_uquantity("-1") === -1, zend_test_zend_ini_parse_quantity("1MB"));"##, r##"Warning: Invalid quantity "1MB": unknown multiplier "B", interpreting as "1" for backwards compatibility in Command line code on line 1
int(1024)
int(31)
bool(true)
int(1)"##, 0);
}

#[test]
fn uquantity_overflow() {
    check(r##"var_dump(zend_test_zend_ini_parse_uquantity("-2"));"##, r##"Warning: Invalid quantity "-2": value is out of range, using overflow result for backwards compatibility in Command line code on line 1
int(2)"##, 0);
}

#[test]
fn deprecated_fn() {
    check(r##"zend_test_deprecated(); zend_test_nodiscard(); echo "x";"##, r##"Deprecated: Function zend_test_deprecated() is deprecated in Command line code on line 1

Warning: The return value of function zend_test_nodiscard() should either be used or intentionally ignored by casting it as (void), custom message in Command line code on line 1
x"##, 0);
}

#[test]
fn consts() {
    check(r##"var_dump(ZEND_CONSTANT_A, ZEND_TEST_DEPRECATED, constant("ZEND_TEST_DEPRECATED"), _ZendTestClass::ZEND_TEST_DEPRECATED);"##, r##"Deprecated: Constant ZEND_TEST_DEPRECATED is deprecated in Command line code on line 1

Deprecated: Constant ZEND_TEST_DEPRECATED is deprecated in Command line code on line 1

Deprecated: Constant _ZendTestClass::ZEND_TEST_DEPRECATED is deprecated in Command line code on line 1
string(6) "global"
int(42)
int(42)
int(42)"##, 0);
}

#[test]
fn ini_entry() {
    check(r##"var_dump(ini_set("zend_test.quantity_value", "1MB"), ini_get("zend_test.quantity_value"));"##, r##"Warning: Invalid "zend_test.quantity_value" setting. Invalid quantity "1MB": unknown multiplier "B", interpreting as "1" for backwards compatibility in Command line code on line 1
string(1) "0"
string(3) "1MB""##, 0);
}

#[test]
fn weakmap() {
    check(r##"$e = new Exception; var_dump(zend_weakmap_attach($e, new stdClass), zend_weakmap_attach($e, 1));"##, r##"bool(true)
bool(false)"##, 0);
}
