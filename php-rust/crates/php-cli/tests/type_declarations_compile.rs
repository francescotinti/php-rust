//! S-195, S-195 cure 98: zend_compile_typename judges a declared type while compiling (duplicates, redundancy, standalone types, intersections)
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn type_decl_0() {
    check(r##"function f(int|INT $a) {}"##, r##"
Fatal error: Duplicate type int is redundant in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_1() {
    check(r##"function f(bool|false $a) {}"##, r##"
Fatal error: Duplicate type false is redundant in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_2() {
    check(r##"function f(true|false $a) {}"##, r##"
Fatal error: Type contains both true and false, bool must be used instead in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_3() {
    check(r##"function f(iterable|array $a) {}"##, r##"
Fatal error: Duplicate type array is redundant in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_4() {
    check(r##"function f(iterable|Traversable $a) {}"##, r##"
Fatal error: Duplicate type Traversable is redundant in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_5() {
    check(r##"namespace N; class A {} function f(A|\N\a $x) {}"##, r##"
Fatal error: Duplicate type N\a is redundant in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_6() {
    check(r##"function f(mixed|int $a) {}"##, r##"
Fatal error: Type mixed can only be used as a standalone type in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_7() {
    check(r##"function f(?mixed $a) {}"##, r##"
Fatal error: Type mixed cannot be marked as nullable since mixed already includes null in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_8() {
    check(r##"function f(?null $a) {}"##, r##"
Fatal error: null cannot be marked as nullable in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_9() {
    check(r##"function f(): ?void {}"##, r##"
Fatal error: Void can only be used as a standalone type in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_10() {
    check(r##"function f(): ?never {}"##, r##"
Fatal error: never can only be used as a standalone type in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_11() {
    check(r##"function f(object|Foo $a) {}"##, r##"
Fatal error: Type Foo|object contains both object and a class type, which is redundant in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_12() {
    check(r##"class C { function f(): static|object {} }"##, r##"
Fatal error: Type static|object contains both object and a class type, which is redundant in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_13() {
    check(r##"function f(iterable|object $a) { echo "ok"; } f([]);"##, r##"ok"##, 0);
}

#[test]
fn type_decl_14() {
    check(r##"function f(iterable|object|Foo $a) {}"##, r##"
Fatal error: Type Traversable|Foo|object|array contains both object and a class type, which is redundant in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_15() {
    check(r##"function f(A&A $a) {}"##, r##"
Fatal error: Duplicate type A is redundant in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_16() {
    check(r##"function f(A&int $a) {}"##, r##"
Fatal error: Type int cannot be part of an intersection type in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_17() {
    check(r##"function f(A&iterable $a) {}"##, r##"
Fatal error: Type Traversable|array cannot be part of an intersection type in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_18() {
    check(r##"function f((A&B)|(A&B) $a) {}"##, r##"
Fatal error: Type A&B is redundant with type A&B in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_19() {
    check(r##"function f((A&B)|(B&A) $a) {}"##, r##"
Fatal error: Type B&A is redundant with type A&B in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_20() {
    check(r##"function f((A&B)|A $a) {}"##, r##"
Fatal error: Type A&B is redundant as it is more restrictive than type A in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_21() {
    check(r##"function f((A&B&C)|(A&B) $a) {}"##, r##"
Fatal error: Type A&B&C is redundant as it is more restrictive than type A&B in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_22() {
    check(r##"function f((A&B)|null $a) { echo "ok"; }"##, r##""##, 0);
}

#[test]
fn type_decl_23() {
    check(r##"function f(void $a) {}"##, r##"
Fatal error: void cannot be used as a parameter type in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_24() {
    check(r##"function f(\int $a) {}"##, r##"
Fatal error: Type declaration 'int' must be unqualified in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_25() {
    check(r##"class C { public int|INT $p; }"##, r##"
Fatal error: Duplicate type int is redundant in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_26() {
    check(r##"class C { const int|string|int X = 1; }"##, r##"
Fatal error: Duplicate type int is redundant in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_27() {
    check(r##"$f = function(int|int $a) {};"##, r##"
Fatal error: Duplicate type int is redundant in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_28() {
    check(r##"echo "before"; function f(int|int $a) {}"##, r##"
Fatal error: Duplicate type int is redundant in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_29() {
    check(r##"if (0) { function f(int|int $a) {} } echo "x";"##, r##"
Fatal error: Duplicate type int is redundant in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_30() {
    check(r##"try { } catch (A|A $e) {} echo "c";"##, r##"c"##, 0);
}

#[test]
fn type_decl_31() {
    check(r##"class C { function f(self|C $a) {} }"##, r##"
Fatal error: Duplicate type C is redundant in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_32() {
    check(r##"trait T { function f(self|self $a) {} }"##, r##"
Fatal error: Duplicate type self is redundant in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_33() {
    check(r##"trait T { function f(self&A $a) {} }"##, r##"
Fatal error: Type self cannot be part of an intersection type in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_34() {
    check(r##"$o = new class { function f(self&A $a) {} };"##, r##"
Fatal error: Type self cannot be part of an intersection type in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_35() {
    check(r##"$f = function(self&A $a) {};"##, r##"
Fatal error: Type self cannot be part of an intersection type in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_36() {
    check(r##"class C { function f(): static|static {} }"##, r##"
Fatal error: Duplicate type static is redundant in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_37() {
    check(r##"class C { function f(): static&A {} }"##, r##"
Fatal error: Type static cannot be part of an intersection type in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_38() {
    check(r##"namespace N; function f(namespace\A|A $a) {}"##, r##"
Fatal error: Duplicate type N\A is redundant in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_39() {
    check(r##"use X\Y; function f(Y|\X\Y $a) {}"##, r##"
Fatal error: Duplicate type X\Y is redundant in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_40() {
    check(r##"use X\Y as Z; function f(Z|\X\Y $a) {}"##, r##"
Fatal error: Duplicate type X\Y is redundant in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_41() {
    check(r##"enum E { case A; function f(self|E $a) {} }"##, r##"
Fatal error: Duplicate type E is redundant in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_42() {
    check(r##"function f(int|string $a, ?int $b, A|B|null $c, (A&B)|C $d, iterable|int $e, null|false ...$r) { echo "ok"; }"##, r##""##, 0);
}

#[test]
fn type_decl_43() {
    check(r##"function f((B&C)|A|(D&B&C) $x) {}"##, r##"
Fatal error: Type D&B&C is redundant as it is more restrictive than type B&C in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn type_decl_44() {
    check(r##"function f(iterable|(Traversable&A) $x) {}"##, r##"
Fatal error: Type Traversable&A is redundant as it is more restrictive than type Traversable in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}
