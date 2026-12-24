//! S-195, lot 40: attribute constructor frames, superglobals unset by the script, zend.exception_ignore_args, internal callers, self/parent in eval, by-reference return, folded-literal fatals, constant()/defined() scope and visibility, trait constants, dynamic ::class, __METHOD__ in class constants, literal callee names.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn attr_ctor_frame() {
    check(r##"#[Deprecated(1)] function f(){} try { f(); } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n",$e->getTraceAsString(); }"##, r##"Deprecated: Function f() is deprecated, 1 in Command line code on line 1"##, 0);
}

#[test]
fn nodiscard_ctor_frame() {
    check(r##"#[NoDiscard(1)] function f(){ return 1; } try { f(); } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n",$e->getTraceAsString(); }"##, r##"Warning: The return value of function f() should either be used or intentionally ignored by casting it as (void), 1 in Command line code on line 1"##, 0);
}

#[test]
fn superglobal_unset() {
    check(r##"function f(){ var_dump($_SERVER); } unset($_SERVER); f(); var_dump(isset($_GET), is_array($_ENV));"##, r##"Warning: Undefined global variable $_SERVER in Command line code on line 1
NULL
bool(true)
bool(true)"##, 0);
}

#[test]
fn superglobal_seeded() {
    check(r##"var_dump(is_array($_SERVER), isset($_SERVER["argv"]), $_GET, $_COOKIE);"##, r##"bool(true)
bool(true)
array(0) {
}
array(0) {
}"##, 0);
}

#[test]
fn ignore_args_trace() {
    check(r##"ini_set("zend.exception_ignore_args","1"); function f($a){ throw new Exception("x"); } try { f(1); } catch (Exception $e) { echo $e->getTraceAsString(),"\n"; var_dump(isset($e->getTrace()[0]["args"])); } var_dump(ini_get("zend.exception_ignore_args")); ini_restore("zend.exception_ignore_args"); try { f(1); } catch (Exception $e) { echo $e->getTraceAsString(); }"##, r##"#0 Command line code(1): f()
#1 {main}
bool(false)
string(1) "1"
#0 Command line code(1): f(1)
#1 {main}"##, 0);
}

#[test]
fn ignore_args_match() {
    check(r##"ini_set("zend.exception_ignore_args","1"); try { echo match(new stdClass) { 1 => 2 }; } catch (\UnhandledMatchError $e) { echo $e->getMessage(),"\n"; } try { echo match("abc") { 1 => 2 }; } catch (\UnhandledMatchError $e) { echo $e->getMessage(); }"##, r##"Unhandled match case of type stdClass
Unhandled match case of type string"##, 0);
}

#[test]
fn called_in_internal() {
    check(r##"class A{} class B{} $f=function(A $a){}; try { array_map($f,[new B]); } catch (TypeError $e) { echo $e->getMessage(),"\n"; } try { $f(new B); } catch (TypeError $e) { echo $e->getMessage(),"\n"; } function g(A $a){} try { call_user_func("g", new B); } catch (TypeError $e) { echo $e->getMessage(); }"##, r##"{closure:Command line code:1}(): Argument #1 ($a) must be of type A, B given
{closure:Command line code:1}(): Argument #1 ($a) must be of type A, B given, called in Command line code on line 1
g(): Argument #1 ($a) must be of type A, B given, called in Command line code on line 1"##, 0);
}

#[test]
fn self_in_eval() {
    check(r##"class K { const F=1; static function f(){ return eval("return self::F + 1;"); } function g(){ return eval("return [self::class, static::class];"); } } class L extends K {} var_dump(K::f(), (new L)->g()); try { eval("return self::F;"); } catch (Error $e) { echo $e->getMessage(); }"##, r##"int(2)
array(2) {
  [0]=>
  string(1) "K"
  [1]=>
  string(1) "L"
}
Cannot access "self" when no class scope is active"##, 0);
}

#[test]
fn parent_in_eval() {
    check(r##"class P { const C="p"; } class K extends P { function g(){ return eval("return parent::C;"); } function h(){ return eval("return new parent;"); } } var_dump((new K)->g(), get_class((new K)->h())); class Q { function g(){ return eval("return parent::C;"); } } try { (new Q)->g(); } catch (Error $e) { echo $e->getMessage(); }"##, r##"string(1) "p"
string(1) "P"
Cannot access "parent" when current class scope has no parent"##, 0);
}

#[test]
fn static_no_scope_text() {
    check(r##"$g = fn() => static::x; try { $g(); } catch (Error $e) { echo $e->getMessage(),"\n"; } try { new static; } catch (Error $e) { echo $e->getMessage(),"\n"; } try { self::x(); } catch (Error $e) { echo $e->getMessage(),"\n"; } try { echo static::class; } catch (Error $e) { echo $e->getMessage(); }"##, r##"Cannot access "static" when no class scope is active
Cannot access "static" when no class scope is active
Cannot access "self" when no class scope is active
Cannot use "static" in the global scope"##, 0);
}

#[test]
fn byref_return_off_end() {
    check(r##"function &f(){ } $x = f(); var_dump($x); function &g(){ return; } $y = g(); function h(){ } var_dump(h());"##, r##"Notice: Only variable references should be returned by reference in Command line code on line 1
NULL

Notice: Only variable references should be returned by reference in Command line code on line 1
NULL"##, 0);
}

#[test]
fn byref_generator_return() {
    check(r##"function &g(){ $v=24; yield $v; return 42; } $g=g(); foreach($g as $x){} var_dump($g->getReturn()); function &k(){ yield 1; } foreach(k() as $x){ var_dump($x); }"##, r##"int(42)

Notice: Only variable references should be yielded by reference in Command line code on line 1
int(1)"##, 0);
}

#[test]
fn fold_spread_fatal() {
    check(r##"var_dump([...42]);"##, r##"Fatal error: Only arrays and Traversables can be unpacked, int given in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn fold_spread_ok() {
    check(r##"const A=[1,2]; var_dump([...A, ...[3]]); function f(){ return [...[1], ...new ArrayIterator([2])]; } var_dump(f());"##, r##"array(3) {
  [0]=>
  int(1)
  [1]=>
  int(2)
  [2]=>
  int(3)
}
array(2) {
  [0]=>
  int(1)
  [1]=>
  int(2)
}"##, 0);
}

#[test]
fn fold_class_number() {
    check(r##"var_dump((1+2)::class);"##, r##"Fatal error: Cannot use "::class" on int in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn fold_class_array() {
    check(r##"var_dump([]::class);"##, r##"Fatal error: Cannot use "::class" on array in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn fold_class_ok() {
    check(r##"$o=new stdClass; var_dump($o::class, stdClass::class, (new ArrayObject)::class);"##, r##"string(8) "stdClass"
string(8) "stdClass"
string(11) "ArrayObject""##, 0);
}

#[test]
fn const_scoped_words() {
    check(r##"class Par { const PC="pc"; private const PPC="ppc"; protected const PRC="prc"; static function a(){ return constant("self::PPC").constant("static::PC"); } } class Kid extends Par { static function t($s){ try { var_dump(constant($s)); } catch (Error $e) { echo $e->getMessage(),"\n"; } var_dump(defined($s)); } } var_dump(Par::a()); foreach (["self::PPC","parent::PPC","static::PC","Par::PPC","Kid::PPC","self::PRC","self::NOPE"] as $s) Kid::t($s); try { constant("self::X"); } catch (Error $e) { echo $e->getMessage(); }"##, r##"string(5) "ppcpc"
Undefined constant self::PPC
bool(false)
Cannot access private constant parent::PPC
bool(false)
string(2) "pc"
bool(true)
Cannot access private constant Par::PPC
bool(false)
Undefined constant Kid::PPC
bool(false)
string(3) "prc"
bool(true)
Undefined constant self::NOPE
bool(false)
Cannot access "self" when no class scope is active"##, 0);
}

#[test]
fn const_visibility_outside() {
    check(r##"class Par { const PC="pc"; private const PPC="ppc"; protected const PRC="prc"; } foreach (["Par::PPC","Par::PRC","Par::PC","\\Par::PC","Nope::X"] as $s) { try { var_dump(constant($s)); } catch (Error $e) { echo $e->getMessage(),"\n"; } var_dump(defined($s)); }"##, r##"Cannot access private constant Par::PPC
bool(false)
Cannot access protected constant Par::PRC
bool(false)
string(2) "pc"
bool(true)
string(2) "pc"
bool(true)
Class "Nope" not found
bool(false)"##, 0);
}

#[test]
fn trait_constant_direct() {
    check(r##"trait T { const A=1; } try { echo T::A; } catch (Error $e) { echo $e->getMessage(),"\n"; } $t="T"; try { echo $t::A; } catch (Error $e) { echo $e->getMessage(),"\n"; } $n="A"; try { echo T::{$n}; } catch (Error $e) { echo $e->getMessage(),"\n"; } class U { use T; } var_dump(U::A);"##, r##"Cannot access trait constant T::A directly
Cannot access trait constant T::A directly
Cannot access trait constant T::A directly
int(1)"##, 0);
}

#[test]
fn dynamic_class_name_fetch() {
    check(r##"class Foo { const BAR="bar"; } $f="Foo"; $n="class"; var_dump($f::{$n}, Foo::{$n}); $b="BAR"; var_dump(Foo::{$b}); try { var_dump(Foo::{"class"}); } catch (Error $e) { echo $e->getMessage(); }"##, r##"string(3) "Foo"
string(3) "Foo"
string(3) "bar"
Undefined constant Foo::class"##, 0);
}

#[test]
fn method_const_in_class_const() {
    check(r##"class C { const M = __METHOD__; const F = __FUNCTION__; const K = __CLASS__; function f(){ return [self::M, self::F, self::K, __METHOD__, __FUNCTION__]; } } var_dump((new C)->f());"##, r##"array(5) {
  [0]=>
  string(0) ""
  [1]=>
  string(0) ""
  [2]=>
  string(1) "C"
  [3]=>
  string(4) "C::f"
  [4]=>
  string(1) "f"
}"##, 0);
}

#[test]
fn literal_callee_backslash() {
    check(r##"namespace Foo; try { ("\\bar")(); } catch (\Error $e) { echo $e->getMessage(),"\n"; } $f="\\bar"; try { $f(); } catch (\Error $e) { echo $e->getMessage(),"\n"; } function baz(){ return "baz"; } echo ("\\Foo\\baz")(), ("\\strtoupper")("x");"##, r##"Call to undefined function bar()
Call to undefined function \bar()
bazX"##, 0);
}

#[test]
fn byref_return_property() {
    check(r##"class P { public $a=[1]; static $s=2; function &m(){ return $this->a; } static function &n(){ return self::$s; } } $p=new P; $r=&$p->m(); $r[]=2; var_dump($p->a); $q=P::n(); var_dump($q); function &w(){ static $o; $o ??= new P; return $o->a; } $z=&w(); $z[]=9; var_dump(w());"##, r##"array(2) {
  [0]=>
  int(1)
  [1]=>
  int(2)
}
int(2)
array(2) {
  [0]=>
  int(1)
  [1]=>
  int(9)
}"##, 0);
}
