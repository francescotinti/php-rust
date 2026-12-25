//! S-195, lot 43: the text of a temporary fetch sent to a by-reference parameter, a property name starting with NUL in unset, a literal that is not a string before :: in a constant expression.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn temp_fetch_byref_text() {
    check(r##"const C = [[7,8]]; class K { const C = [3]; static $s = [9]; } function test() { $a = [[1,2]]; foreach ([fn() => byRef(C[0]), fn() => byRef([1,2][0]), fn() => byRef("abc"[0]), fn() => byRef(K::C[0]), fn() => byRef(C[0][1]), fn() => byRef(K::$s[0]), fn() => byRef(func_get_args()[0])] as $f) { try { $f(1); } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } byRef($a[0][1]); } function byRef(&$arg) { echo "in:", json_encode($arg), "\n"; } test();"##, r##"Error: Cannot use temporary expression in write context
Error: Cannot use temporary expression in write context
Error: Cannot use temporary expression in write context
Error: Cannot use temporary expression in write context
Error: Cannot use temporary expression in write context
in:9
Error: Cannot use temporary expression in write context
in:2"##, 0);
}

#[test]
fn unset_nul_property_name() {
    check(r##"class A { function __unset($prop) { echo "magic\n"; unset($this->$prop); } } $a = new A(); $prop = "\0"; try { unset($a->$prop); } catch (Error $e) { echo get_class($e), ": ", addcslashes($e->getMessage(), "\0"), "\n"; } $s = new stdClass; $s->x = 1; $n = "\0A\0x"; try { unset($s->$n); echo "no error\n"; } catch (Error $e) { echo addcslashes($e->getMessage(), "\0"), "\n"; } $e2 = ""; unset($s->$e2); unset($s->x, $s->nope); var_dump($s);"##, r##"magic
Error: Cannot access property starting with "\0"
Cannot access property starting with "\0"
object(stdClass)#3 (0) {
}"##, 0);
}

#[test]
fn class_literal_in_const_expr_a() {
    check(r##"const B = []::{A};"##, r##"Fatal error: Class name must be a valid object or a string in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn class_literal_in_const_expr_b() {
    check(r##"function f($p = (1)::{A}) {} echo "no";"##, r##"Fatal error: Class name must be a valid object or a string in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn class_literal_in_const_expr_c() {
    check(r##"class Q { const Z = [1]::A; } echo "no";"##, r##"Fatal error: Illegal class name in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn class_literal_in_const_expr_ok() {
    check(r##"class K { const A = 5; } const B = "K"::{"A"}; var_dump(B); const X = 1; try { echo K::{"A"}, "\n"; } catch (Error $e) { echo $e->getMessage(); }"##, r##"int(5)
5"##, 0);
}

#[test]
fn class_literal_class_null() {
    check(r##"const B = (null)::class;"##, r##"Fatal error: (expression)::class cannot be used in constant expressions in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn class_literal_class_number() {
    check(r##"const B = (1)::class;"##, r##"Fatal error: Illegal class name in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn class_literal_class_array() {
    check(r##"function f($p = [1]::class) {} echo "no";"##, r##"Fatal error: (expression)::class cannot be used in constant expressions in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}
