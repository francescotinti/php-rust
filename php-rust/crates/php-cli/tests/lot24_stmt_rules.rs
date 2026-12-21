//! S-195, lot 24: statements Zend refuses while compiling: closure `use` lists, a second default, try alone, variadics, declare, readonly classes, generator return types, $GLOBALS, nullsafe chains by reference.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn cu_auto() {
    check(r##"function test() {
$fn = function() use($GLOBALS) {};
}"##, r##"Fatal error: Cannot use auto-global as lexical variable in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn cu_auto2() {
    check(r##"$fn = function() use(
$_GET) {};"##, r##"Fatal error: Cannot use auto-global as lexical variable in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn cu_param() {
    check(r##"$a = 1;
$fn = function ($a) use ($a) {
};"##, r##"Fatal error: Cannot use lexical variable $a as a parameter name in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn cu_twice() {
    check(r##"$a = 1;
$fn = function() use ($a,
 &$a) {
};"##, r##"Fatal error: Cannot use variable $a twice in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn cu_this() {
    check(r##"$fn = function() use ($this) {};"##, r##"Fatal error: Cannot use $this as lexical variable in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn cu_ok() {
    check(r##"$a = 1; $b = 2;
$fn = function($c) use ($a, &$b) { return $a; };
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn cu_static() {
    check(r##"$a = null;
function () use (&$a) {
static $a;
};"##, r##"Fatal error: Duplicate declaration of static variable $a in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn cu_static2() {
    check(r##"function f() {
static $a;
static $a;
}"##, r##"Fatal error: Duplicate declaration of static variable $a in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn cu_static_ok() {
    check(r##"function f() { static $a; if (1) { static $b; } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn cu_static_param() {
    check(r##"function f($a) {
static $a;
}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn md_match() {
    check(r##"match (1) {
default => "foo",
1 => "bar",
default => "qux",
};"##, r##"Fatal error: Match expressions may only contain one default arm in Command line code on line 4
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn md_switch() {
    check(r##"switch (1) {
case 2: break;
default: break;
default:
 break;
default: break;
}"##, r##"Fatal error: Switch statements may only contain one default clause in Command line code on line 4
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn md_switch_alt() {
    check(r##"switch (1):
default: break;
default: break;
endswitch;"##, r##"Fatal error: Switch statements may only contain one default clause in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn md_ok() {
    check(r##"echo match (1) { 1 => "a", default => "b" };
switch (1) { case 1: echo "c"; break; default: echo "d"; }"##, r##"ac"##, 0);
}

#[test]
fn tr_alone() {
    check(r##"function foo () {
try {
echo "3";
}
}
foo();"##, r##"Fatal error: Cannot use try without catch or finally in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn va_default() {
    check(r##"function test(...$args = 123) {}"##, r##"Fatal error: Variadic parameter cannot have a default value in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn va_last() {
    check(r##"function test($foo, ...$bar, $baz) {}"##, r##"Fatal error: Only the last parameter can be variadic in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn va_last_m() {
    check(r##"class C {
function test(...$bar,
 $baz) {}
}"##, r##"Fatal error: Only the last parameter can be variadic in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn va_closure() {
    check(r##"$f = function(...$a, $b) {};"##, r##"Fatal error: Only the last parameter can be variadic in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn va_arrow() {
    check(r##"$f = fn(...$a = 1) => 1;"##, r##"Fatal error: Variadic parameter cannot have a default value in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn va_ok() {
    check(r##"function test($a, ...$b) {}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn st_second() {
    check(r##"echo 1;
declare(strict_types=1);"##, r##"Fatal error: strict_types declaration must be the very first statement in the script in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn st_first() {
    check(r##"declare(strict_types=1);
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn st_after_declare() {
    check(r##"declare(ticks=1);
declare(strict_types=1);
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn st_block() {
    check(r##"declare(strict_types=1) {
var_dump(strlen("abc"));
}"##, r##"Fatal error: strict_types declaration must not use block mode in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn st_colon() {
    check(r##"declare(strict_types=1):
echo 1;
enddeclare;"##, r##"Fatal error: strict_types declaration must not use block mode in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn st_in_fn() {
    check(r##"function f() {
declare(strict_types=1);
}"##, r##"Fatal error: strict_types declaration must be the very first statement in the script in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn st_value() {
    check(r##"declare(strict_types=2);"##, r##"Fatal error: strict_types declaration must have 0 or 1 as its value in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn st_value2() {
    check(r##"declare(strict_types=X);"##, r##"Fatal error: declare(strict_types) value must be a literal in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn st_ns() {
    check(r##"namespace A;
declare(strict_types=1);"##, r##"Fatal error: strict_types declaration must be the very first statement in the script in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn dc_ticks() {
    check(r##"declare(ticks = UNKNOWN_CONST) {
echo "Done";
}"##, r##"Fatal error: declare(ticks) value must be a literal in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ro_untyped() {
    check(r##"readonly class Foo
{
public $bar;
}"##, r##"Fatal error: Readonly property Foo::$bar must have type in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ro_static() {
    check(r##"readonly class Foo
{
public static int $bar;
}"##, r##"Fatal error: Static property Foo::$bar cannot be readonly in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ro_hooked() {
    check(r##"readonly class C {
public int $prop { set => $value; }
}"##, r##"Fatal error: Hooked properties cannot be readonly in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ro_cpp_untyped() {
    check(r##"readonly class C {
public function __construct(public $p) {}
}"##, r##"Fatal error: Readonly property C::$p must have type in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ro_ok() {
    check(r##"readonly class C { public int $a; public function __construct(public string $b) {} }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn gn_ret() {
    check(r##"function test1() : StdClass {
yield 1;
}"##, r##"Fatal error: Generator return type must be a supertype of Generator, StdClass given in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn gn_ret_union() {
    check(r##"function test1() : StdClass|ArrayObject|array {
yield 1;
}"##, r##"Fatal error: Generator return type must be a supertype of Generator, StdClass|ArrayObject|array given in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn gn_never() {
    check(r##"function test1() : never {
yield 1;
}"##, r##"Fatal error: Generator return type must be a supertype of Generator, never given in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn gn_ok() {
    check(r##"function a(): Generator { yield 1; } function b(): iterable { yield 1; } function c(): Traversable|int { yield 1; } function d(): mixed { yield 1; } function e(): object { yield 1; } function f(): Iterator { yield 1; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn gn_void() {
    check(r##"function test1() : void {
yield 1;
}"##, r##"Fatal error: Generator return type must be a supertype of Generator, void given in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn gn_closure() {
    check(r##"$f = function(): int {
yield 1;
};"##, r##"Fatal error: Generator return type must be a supertype of Generator, int given in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn gn_method() {
    check(r##"class C { function m(): ?StdClass {
yield 1;
} }"##, r##"Fatal error: Generator return type must be a supertype of Generator, ?StdClass given in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn gn_nullable() {
    check(r##"function a(): ?Generator { yield 1; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn gl_assign() {
    check(r##"$a = 1;
$GLOBALS = [];"##, r##"Fatal error: $GLOBALS can only be modified using the $GLOBALS[$name] = $value syntax in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn gl_op() {
    check(r##"$GLOBALS += [];"##, r##"Fatal error: $GLOBALS can only be modified using the $GLOBALS[$name] = $value syntax in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn gl_coalesce() {
    check(r##"$GLOBALS ??= [];"##, r##"Fatal error: $GLOBALS can only be modified using the $GLOBALS[$name] = $value syntax in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn gl_list() {
    check(r##"list($GLOBALS) = [1];"##, r##"Fatal error: $GLOBALS can only be modified using the $GLOBALS[$name] = $value syntax in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn gl_list2() {
    check(r##"[$a, [$GLOBALS]] = [1, [2]];"##, r##"Fatal error: $GLOBALS can only be modified using the $GLOBALS[$name] = $value syntax in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn gl_ref_lhs() {
    check(r##"$var = [];
$GLOBALS =& $var;"##, r##"Fatal error: $GLOBALS can only be modified using the $GLOBALS[$name] = $value syntax in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn gl_ref_rhs() {
    check(r##"$var = [];
$var =& $GLOBALS;"##, r##"Fatal error: Cannot acquire reference to $GLOBALS in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn gl_foreach() {
    check(r##"foreach ([1] as $GLOBALS) {}"##, r##"Fatal error: $GLOBALS can only be modified using the $GLOBALS[$name] = $value syntax in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn gl_foreach_ref() {
    check(r##"foreach ([1] as &$GLOBALS) {}"##, r##"Fatal error: $GLOBALS can only be modified using the $GLOBALS[$name] = $value syntax in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn gl_foreach_key() {
    check(r##"foreach ([1] as $GLOBALS => $v) {}"##, r##"Fatal error: $GLOBALS can only be modified using the $GLOBALS[$name] = $value syntax in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn gl_unset() {
    check(r##"unset($GLOBALS);"##, r##"Fatal error: $GLOBALS can only be modified using the $GLOBALS[$name] = $value syntax in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn gl_append() {
    check(r##"$GLOBALS[] = 1;"##, r##"Fatal error: Cannot append to $GLOBALS in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn gl_inc() {
    check(r##"$GLOBALS++;"##, r##"Fatal error: $GLOBALS can only be modified using the $GLOBALS[$name] = $value syntax in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn gl_preinc() {
    check(r##"--$GLOBALS;"##, r##"Fatal error: $GLOBALS can only be modified using the $GLOBALS[$name] = $value syntax in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn gl_ok() {
    check(r##"$GLOBALS["x"] = 1; unset($GLOBALS["x"]); $GLOBALS["y"][] = 2; $a = $GLOBALS; foreach ($GLOBALS as $k => $v) {} echo isset($GLOBALS["y"]) ? "ok" : "no";"##, r##"ok"##, 0);
}

#[test]
fn gl_fn() {
    check(r##"function f() {
$GLOBALS = 1;
}"##, r##"Fatal error: $GLOBALS can only be modified using the $GLOBALS[$name] = $value syntax in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn gl_global() {
    check(r##"function f() { global $GLOBALS; }
echo "x";"##, r##"x"##, 0);
}

#[test]
fn gl_static() {
    check(r##"function f() { static $GLOBALS; }
echo "x";"##, r##"x"##, 0);
}

#[test]
fn gl_param() {
    check(r##"function f($GLOBALS) {}
echo "x";"##, r##"Fatal error: Cannot re-assign auto-global variable GLOBALS in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ns_ref_ret() {
    check(r##"function &get_bar_ref($foo) {
return $foo?->bar;
}"##, r##"Fatal error: Cannot take reference of a nullsafe chain in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ns_ref_yield() {
    check(r##"function &test($object) {
yield $object->y?->y;
}"##, r##"Fatal error: Cannot take reference of a nullsafe chain in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ns_ref_yield_pair() {
    check(r##"function &test($object) {
yield 1 => $object?->y;
}"##, r##"Fatal error: Cannot take reference of a nullsafe chain in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ns_ref_list() {
    check(r##"[&$y]=$y->y?->y;"##, r##"Fatal error: Cannot take reference of a nullsafe chain in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ns_ref_list2() {
    check(r##"[&$y]=$y?->y->y;"##, r##"Fatal error: Cannot take reference of a nullsafe chain in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ns_ref_ok() {
    check(r##"function &f($o) { return $o->a; } function g($o) { return $o?->a; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn ns_ref_method() {
    check(r##"class C { function &m($o) {
return $o?->a();
} }"##, r##""##, 0);
}

#[test]
fn ns_ref_closure() {
    check(r##"$f = function &($o) {
return $o?->a;
};"##, r##"Fatal error: Cannot take reference of a nullsafe chain in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ns_ref_arrow() {
    check(r##"$f = fn &($o) => $o?->a;"##, r##"Fatal error: Cannot take reference of a nullsafe chain in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn yf_ref() {
    check(r##"function &gen() {
yield from [];
}"##, r##"Fatal error: Cannot use "yield from" inside a by-reference generator in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn yf_ok() {
    check(r##"function gen() { yield from []; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn th_coalesce() {
    check(r##"class Test {
public function foobar() {
$this ??= 123;
}
}"##, r##"Fatal error: Cannot re-assign $this in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn th_plus() {
    check(r##"class Test {
public function foobar() {
$this += 123;
}
}"##, r##""##, 0);
}

#[test]
fn th_inc() {
    check(r##"class Test {
public function foobar() {
$this++;
}
}"##, r##""##, 0);
}

#[test]
fn st_empty() {
    check(r##"// c
?>
<?php
declare(strict_types=1);
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn st_semicolon() {
    check(r##";
declare(strict_types=1);
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn st_html() {
    check(r##"?>
html
<?php
declare(strict_types=1);"##, r##"Fatal error: strict_types declaration must be the very first statement in the script in Command line code on line 4
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn gl_list_ref() {
    check(r##"list(&$GLOBALS) = [1];"##, r##"Fatal error: Cannot assign reference to non referenceable value in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}
