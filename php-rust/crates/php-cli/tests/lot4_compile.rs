//! S-195, lot 4: more compile-time diagnostics — the non-canonical casts (scanner), the backtick operator, a use of a
//! non-compound name, continue targeting a switch, private final methods, "&" on a void function.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot4cw_casts() {
    check(r##"$a = "1"; var_dump((boolean) $a, (double) $a, (integer) $a, (binary) $a, (bool) $a, (float) $a, (int) $a, (string) $a, (Boolean)$a, ( integer )$a);"##, r##"Deprecated: Non-canonical cast (boolean) is deprecated, use the (bool) cast instead in Command line code on line 1

Deprecated: Non-canonical cast (double) is deprecated, use the (float) cast instead in Command line code on line 1

Deprecated: Non-canonical cast (integer) is deprecated, use the (int) cast instead in Command line code on line 1

Deprecated: Non-canonical cast (binary) is deprecated, use the (string) cast instead in Command line code on line 1

Deprecated: Non-canonical cast (boolean) is deprecated, use the (bool) cast instead in Command line code on line 1

Deprecated: Non-canonical cast (integer) is deprecated, use the (int) cast instead in Command line code on line 1
bool(true)
float(1)
int(1)
string(1) "1"
bool(true)
float(1)
int(1)
string(1) "1"
bool(true)
int(1)"##, 0);
}

#[test]
fn lot4cw_cast_order() {
    check(r##"function f(int $a = null) {} class _ {} $x = (integer) "3"; echo "ok\n";"##, r##"Deprecated: Non-canonical cast (integer) is deprecated, use the (int) cast instead in Command line code on line 1

Deprecated: f(): Implicitly marking parameter $a as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 1

Deprecated: Using "_" as a class name is deprecated since 8.4 in Command line code on line 1
ok"##, 0);
}

#[test]
fn lot4cw_use_nc() {
    check(r##"use A; use B as C; use D\E; use function f; use const K; use \G; echo "ok\n";"##, r##"Warning: The use statement with non-compound name 'A' has no effect in Command line code on line 1

Warning: The use statement with non-compound name 'f' has no effect in Command line code on line 1

Warning: The use statement with non-compound name 'K' has no effect in Command line code on line 1

Warning: The use statement with non-compound name 'G' has no effect in Command line code on line 1
ok"##, 0);
}

#[test]
fn lot4cw_use_ns() {
    check(r##"namespace N; use A; use B\C; echo "ok\n";"##, r##"ok"##, 0);
}

#[test]
fn lot4cw_use_braced() {
    check(r##"namespace { use Foo; use Bar\{Baz}; echo "ok\n"; } namespace M { use Qux; }"##, r##"Warning: The use statement with non-compound name 'Foo' has no effect in Command line code on line 1
ok"##, 0);
}

#[test]
fn lot4cw_cont_sw() {
    check(r##"foreach ([1, 2] as $v) { switch ($v) { case 1: continue; case 2: continue 2; } echo $v, "\n"; } switch (1) { case 1: continue; } function f() { switch (1) { default: continue; } } while (true) { switch (1) { case 1: while (true) { continue 2; } } break; } echo "ok\n";"##, r##"Warning: "continue" targeting switch is equivalent to "break". Did you mean to use "continue 2"? in Command line code on line 1

Warning: "continue" targeting switch is equivalent to "break" in Command line code on line 1

Warning: "continue" targeting switch is equivalent to "break" in Command line code on line 1

Warning: "continue 2" targeting switch is equivalent to "break 2". Did you mean to use "continue 3"? in Command line code on line 1
1
ok"##, 0);
}

#[test]
fn lot4cw_cont_sw2() {
    check(r##"for ($i = 0; $i < 1; $i++) { foreach ([1] as $v) { switch ($v) { case 1: continue 1; } switch ($v) { case 1: switch (2) { case 2: continue 2; } } } } $f = function () { foreach ([1] as $x) { switch ($x) { default: continue; } } }; echo "ok\n";"##, r##"Warning: "continue" targeting switch is equivalent to "break". Did you mean to use "continue 2"? in Command line code on line 1

Warning: "continue 2" targeting switch is equivalent to "break 2". Did you mean to use "continue 3"? in Command line code on line 1

Warning: "continue" targeting switch is equivalent to "break". Did you mean to use "continue 2"? in Command line code on line 1
ok"##, 0);
}

#[test]
fn lot4cw_priv_final() {
    check(r##"class A { final private function f() {} private final function __construct() {} final private static function s() {} final protected function p() {} } trait T { final private function t() {} } enum E { case X; final private function e() {} } echo "ok\n";"##, r##"Warning: Private methods cannot be final as they are never overridden by other classes in Command line code on line 1

Warning: Private methods cannot be final as they are never overridden by other classes in Command line code on line 1

Warning: Private methods cannot be final as they are never overridden by other classes in Command line code on line 1

Warning: Private methods cannot be final as they are never overridden by other classes in Command line code on line 1
ok"##, 0);
}

#[test]
fn lot4cw_void_ref() {
    check(r##"function &test(): void {} class V { function &m(): void {} static function &s(): void {} } $c = function &(): void {}; function &ok(): ?int { static $x; return $x; } echo "ok\n";"##, r##"Deprecated: test(): Returning by reference from a void function is deprecated in Command line code on line 1

Deprecated: V::m(): Returning by reference from a void function is deprecated in Command line code on line 1

Deprecated: V::s(): Returning by reference from a void function is deprecated in Command line code on line 1

Deprecated: {closure:Command line code:1}(): Returning by reference from a void function is deprecated in Command line code on line 1
ok"##, 0);
}

#[test]
fn lot4cw_void_ref2() {
    check(r##"function &t(int $a = null, $z = 1, $b): void {} echo "ok\n";"##, r##"Deprecated: t(): Returning by reference from a void function is deprecated in Command line code on line 1

Deprecated: t(): Implicitly marking parameter $a as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 1

Deprecated: t(): Optional parameter $z declared before required parameter $b is implicitly treated as a required parameter in Command line code on line 1
ok"##, 0);
}

#[test]
fn lot4cw_backtick_dep() {
    check(r##"function g() { return `true`; } echo "ok\n";"##, r##"Deprecated: The backtick (`) operator is deprecated, use shell_exec() instead in Command line code on line 1
ok"##, 0);
}
