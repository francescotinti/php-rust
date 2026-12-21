//! S-195, lot 25: a nested ternary without parentheses, a named argument given twice to an attribute, qualified names ending in a reserved type word.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn te_1() {
    check(r##"echo true ? 1 : false ? 2 : 3;"##, r##"Fatal error: Unparenthesized `a ? b : c ? d : e` is not supported. Use either `(a ? b : c) ? d : e` or `a ? b : (c ? d : e)` in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn te_2() {
    check(r##"echo true ?: false ? 2 : 3;"##, r##"Fatal error: Unparenthesized `a ?: b ? c : d` is not supported. Use either `(a ?: b) ? c : d` or `a ?: (b ? c : d)` in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn te_3() {
    check(r##"echo true ? 1 : false ?: 3;"##, r##"Fatal error: Unparenthesized `a ? b : c ?: d` is not supported. Use either `(a ? b : c) ?: d` or `a ? b : (c ?: d)` in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn te_ok1() {
    check(r##"echo (true ? 1 : false) ? 2 : 3;"##, r##"2"##, 0);
}

#[test]
fn te_ok2() {
    check(r##"echo true ? 1 : (false ? 2 : 3);"##, r##"1"##, 0);
}

#[test]
fn te_ok3() {
    check(r##"echo true ?: false ?: 3;"##, r##"1"##, 0);
}

#[test]
fn te_ok4() {
    check(r##"echo true ? (false ? 1 : 2) : 3; echo true ? false ? 1 : 2 : 3;"##, r##"22"##, 0);
}

#[test]
fn te_mid() {
    check(r##"echo 1 ? 2 : 3 ? 4 : 5 ? 6 : 7;"##, r##"Fatal error: Unparenthesized `a ? b : c ? d : e` is not supported. Use either `(a ? b : c) ? d : e` or `a ? b : (c ? d : e)` in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn te_coal() {
    check(r##"echo null ?? 1 ? 2 : 3; echo 1 ? 2 : null ?? 3;"##, r##"22"##, 0);
}

#[test]
fn te_assign() {
    check(r##"$a = 1 ? 2 : $b = 0 ? 3 : 4; echo $a;"##, r##"2"##, 0);
}

#[test]
fn fc_ok() {
    check(r##"$f = strlen(...); echo $f("ab");"##, r##"2"##, 0);
}

#[test]
fn np_attr_dup() {
    check(r##"#[A(a: 1, a: 2)] class C {}"##, r##"Fatal error: Duplicate named parameter $a in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn np_call_dup() {
    check(r##"function f($a) {} f(a: 1, a: 2);"##, r##"Fatal error: Uncaught Error: Named parameter $a overwrites previous argument in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn np_attr_pos_after() {
    check(r##"#[A(a: 1, 2)] class C {}"##, r##"Fatal error: Cannot use positional argument after named argument in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn np_attr_unpack() {
    check(r##"#[A(...[1])] class C {}"##, r##"Fatal error: Cannot use unpacking in attribute argument list in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ty_ns_int() {
    check(r##"namespace foo; function f(namespace\int $a) {}"##, r##"Fatal error: Type declaration 'int' must be unqualified in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ty_rel_int() {
    check(r##"namespace foo; function f(bar\int $a) {}"##, r##"Fatal error: Cannot use "foo\bar\int" as a type name as it is reserved in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ty_fq_int() {
    check(r##"function f(\int $a) {}"##, r##"Fatal error: Type declaration 'int' must be unqualified in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ty_rel_ret() {
    check(r##"namespace foo; function f(): bar\string {}"##, r##"Fatal error: Cannot use "foo\bar\string" as a type name as it is reserved in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ty_rel_ok() {
    check(r##"namespace foo; function f(bar\Baz $a) {} echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn ty_fq_mixed() {
    check(r##"function f(\mixed $a) {}"##, r##"Fatal error: Type declaration 'mixed' must be unqualified in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ty_rel_iterable() {
    check(r##"namespace foo; function f(bar\iterable $a) {}"##, r##"Fatal error: Cannot use "foo\bar\iterable" as a type name as it is reserved in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ty_rel_prop() {
    check(r##"namespace foo; class C { public bar\bool $p; }"##, r##"Fatal error: Cannot use "foo\bar\bool" as a type name as it is reserved in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ty_fq_array() {
    check(r##"function f(\array $a) {} echo "ok";"##, r##"Fatal error: Cannot use "array" as a type name as it is reserved in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ty_ns_self() {
    check(r##"namespace foo; class C { function f(namespace\self $a) {} } echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn te_ml() {
    check(r##"echo true
    ? 1
    : false
    ? 2
    : 3;"##, r##"Fatal error: Unparenthesized `a ? b : c ? d : e` is not supported. Use either `(a ? b : c) ? d : e` or `a ? b : (c ? d : e)` in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn np_ml() {
    check(r##"#[
  A(a: 1,
    a: 2)]
class C {}"##, r##"Fatal error: Duplicate named parameter $a in Command line code on line 4
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ty_ml() {
    check(r##"namespace foo;
function f(
    bar\int $a
) {}"##, r##"Fatal error: Cannot use "foo\bar\int" as a type name as it is reserved in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ty_ns_array() {
    check(r##"namespace foo; function f(namespace\array $a) {}"##, r##"Fatal error: Cannot use "foo\array" as a type name as it is reserved in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ty_use_int() {
    check(r##"use Foo\int;"##, r##"Fatal error: Cannot use Foo\int as int because 'int' is a special class name in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ty_new_rel() {
    check(r##"namespace foo; function f() { return new bar\int; } echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn ty_catch_rel() {
    check(r##"namespace foo; try {} catch (bar\int $e) {} echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn ty_ret_fq_ns() {
    check(r##"function f(): \foo\string {}"##, r##"Fatal error: Cannot use "foo\string" as a type name as it is reserved in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn np_fn() {
    check(r##"#[A(a: 1, a: 2)]
function f() {}"##, r##"Fatal error: Duplicate named parameter $a in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn np_prop() {
    check(r##"class C {
  #[A(b: 1, b: 2)]
  public $p;
}"##, r##"Fatal error: Duplicate named parameter $b in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}
