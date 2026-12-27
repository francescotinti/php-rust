//! S-195, lot 61: nullsafe in isset/empty/??, WeakMap append, generator arguments, force-closed yield from, closure methods and «called in», Closure static members, unset of an undefined variable, by-reference returns of static calls, parse tails.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn nullsafe_inside_isset_and_empty() {
    check(r##"class O { public $p = 5; public $n = null; public $o; public $arr = ['k' => 1]; } class Mg { function __isset($n) { echo "isset($n) "; return $n === 'yes'; } function __get($n) { echo "get($n) "; return 7; } } $o = new O; $o->o = new O; $nul = null; $mg = new Mg; var_dump(isset($o?->p), isset($o?->n), isset($o?->nope), isset($nul?->p), isset($und?->p), isset($o?->o?->p), isset($o?->n?->p), isset($o?->arr['k']), isset($nul?->arr['k']), isset($o?->{'p'}), isset($o?->p, $nul?->p)); var_dump(empty($o?->p), empty($nul?->p), empty($und?->p), empty($o?->o?->p)); var_dump(isset($mg?->yes), isset($mg?->no), empty($mg?->yes));"##, r##"bool(true)
bool(false)
bool(false)
bool(false)
bool(false)
bool(true)
bool(false)
bool(true)
bool(false)
bool(true)
bool(false)
bool(false)
bool(true)
bool(true)
bool(false)
isset(yes) isset(no) isset(yes) get(yes) bool(true)
bool(false)
bool(false)"##, 0);
}

#[test]
fn nullsafe_under_coalesce_is_silent() {
    check(r##"class O { public $p = 5; public $n = null; function m() { return $this; } } $o = new O; var_dump($und?->foo ?? 'd', $u2?->a->b ?? 'd', $u3?->a['x'] ?? 'd', $o?->p ?? 'd', $o?->n ?? 'd', $o?->nope ?? 'd', $u4?->foo() ?? 1, $u5?->foo()->bar ?? 2, isset($u6?->foo()->x), $o?->m()?->p ?? 3); var_dump($u7?->foo); var_dump($u8?->a?->foo() ?? 5); var_dump(empty($u9?->foo()));"##, r##"string(1) "d"
string(1) "d"
string(1) "d"
int(5)
string(1) "d"
string(1) "d"
int(1)
int(2)
bool(false)
int(5)

Warning: Undefined variable $u7 in Command line code on line 1
NULL

Warning: Undefined variable $u8 in Command line code on line 1
int(5)

Warning: Undefined variable $u9 in Command line code on line 1
bool(true)"##, 0);
}

#[test]
fn self_class_in_a_const_statement() {
    check(r##"foreach (['const A1 = self::class;', 'const A2 = parent::class;', 'const A3 = [self::class];', 'echo self::class;', 'const A4 = static::class;'] as $c) { try { eval($c); echo "ok\n"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class T { function f() { eval('const FOO = self::class;'); return FOO; } } var_dump((new T)->f());"##, r##"Error: Cannot use "self" when no class scope is active
Error: Cannot use "self" when no class scope is active
Error: Cannot use "self" when no class scope is active
Error: Cannot use "self" in the global scope

Fatal error: static::class cannot be used for compile-time class name resolution in Command line code(1) : eval()'d code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn weakmap_refuses_append() {
    check(r##"$m = new WeakMap; foreach ([function() use ($m) { $m[] = 1; }, function() use ($m) { $m[][1] = 1; }, function() use ($m) { $m[null] = 1; }, function() use ($m) { $m[1] = 1; }] as $f) { try { $f(); echo "ok\n"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } $ao = new ArrayObject; $ao[] = 1; var_dump(count($ao));"##, r##"Error: Cannot append to WeakMap
Error: Cannot append to WeakMap
TypeError: WeakMap key must be an object
TypeError: WeakMap key must be an object
int(1)"##, 0);
}

#[test]
fn generator_methods_read_their_argument() {
    check(r##"function gen() { $x = yield 1; var_dump($x); yield 2; } $g = gen(); $g->current(); $g->send($y); try { $g->throw($z); } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } $v = 5; $h = gen(); $h->current(); $h->send($v); function g2() { $g = yield; $g->send($w); } $k = g2(); try { $k->send($k); } catch (Error $e) { echo $e->getMessage(), "\n"; }"##, r##"Warning: Undefined variable $y in Command line code on line 1
NULL

Warning: Undefined variable $z in Command line code on line 1
TypeError: Generator::throw(): Argument #1 ($exception) must be of type Throwable, null given
int(5)

Warning: Undefined variable $w in Command line code on line 1
Cannot resume an already running generator"##, 0);
}

#[test]
fn yield_from_in_a_force_closed_generator() {
    check(r##"function gen1() { echo "gen1\n"; yield 1; } function gen2() { try { echo "try\n"; yield from gen1(); } finally { echo "finally\n"; yield from gen1(); } } try { $gen = gen2(); $gen->rewind(); unset($gen); } catch (Error $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } function gen3() { try { yield 1; } finally { echo "fin3\n"; yield 2; } } try { $g = gen3(); $g->rewind(); unset($g); } catch (Error $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } function gen4() { try { yield 1; } finally { echo "fin4\n"; foreach ((function() { yield from [7, 8]; })() as $v) { echo $v, "\n"; } } } $g4 = gen4(); $g4->rewind(); unset($g4); echo "end\n";"##, r##"try
gen1
finally
Error: Cannot use "yield from" in a force-closed generator
fin3
Error: Cannot yield from finally in a force-closed generator
fin4
7
8
end"##, 0);
}

#[test]
fn final_alias_of_a_private_trait_constructor() {
    check(r##"eval('trait Bar { final private function __construct() {} } trait Baz { private function m() {} private function __construct() {} } class A1 { use Bar { __construct as final; } } class A2 { use Baz { m as final; } } class A4 { use Baz { __construct as final; } }'); echo "done\n";"##, r##"Warning: Private methods cannot be final as they are never overridden by other classes in Command line code(1) : eval()'d code on line 1
done"##, 0);
}

#[test]
fn no_called_in_through_closure_methods() {
    check(r##"class A {} class B {} $f = function (A $a) {}; $b = new B; foreach ([fn() => $f($b), fn() => $f->__invoke($b), fn() => call_user_func([$f, '__invoke'], $b), fn() => call_user_func($f, $b), fn() => $f->call(new A, $b), fn() => $f(...)($b)] as $i => $c) { try { $c(); } catch (Error $e) { echo $i, ' ', $e->getMessage(), "\n"; } }"##, r##"0 {closure:Command line code:1}(): Argument #1 ($a) must be of type A, B given, called in Command line code on line 1
1 {closure:Command line code:1}(): Argument #1 ($a) must be of type A, B given
2 {closure:Command line code:1}(): Argument #1 ($a) must be of type A, B given
3 {closure:Command line code:1}(): Argument #1 ($a) must be of type A, B given, called in Command line code on line 1
4 A::{closure:Command line code:1}(): Argument #1 ($a) must be of type A, B given
5 {closure:Command line code:1}(): Argument #1 ($a) must be of type A, B given, called in Command line code on line 1"##, 0);
}

#[test]
fn reflection_function_invokes_a_closure() {
    check(r##"class A {} class B {} $f = function (A $a) { return 'ok'; }; $g = fn(int $x) => $x * 2; $rf = new ReflectionFunction($f); var_dump($rf->invoke(new A), $rf->invokeArgs([new A]), (new ReflectionFunction($g))->invoke(4), (new ReflectionFunction('strlen'))->invoke('abc')); try { $rf->invoke(new B); } catch (Error $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } $h = function () { throw new Exception("inner"); }; try { (new ReflectionFunction($h))->invoke(); } catch (Exception $e) { echo $e->getMessage(), "\n"; }"##, r##"string(2) "ok"
string(2) "ok"
int(8)
int(3)
TypeError: {closure:Command line code:1}(): Argument #1 ($a) must be of type A, B given
inner"##, 0);
}

#[test]
fn self_typed_property_of_an_anonymous_class() {
    check(r##"$foo = new class { public self $v; public ?self $w; public self|int $u; }; class N { public self $v; } foreach ([function() use ($foo) { $foo->v = 0; }, function() use ($foo) { $foo->w = 0; }, function() use ($foo) { $foo->u = []; }, function() { (new N)->v = 0; }, function() use ($foo) { $foo->v = $foo; echo "set\n"; }] as $f) { try { $f(); } catch (Error $e) { echo $e->getMessage(), "\n"; } }"##, r##"Fatal error: Cannot use temporary expression in write context in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn unset_of_an_offset_of_an_undefined_variable() {
    check(r##"unset($x[0]); unset($y[0][0]); unset($z->p); unset($w->p[0]); unset($v[0]->p); unset($q->p->r); $n = null; unset($n[0]); unset($n[0][1]); $arr = []; unset($arr['a']['b']); function q() { unset($loc[1]); static $s; unset($s[1]); } q(); $k = 'dyn'; unset($$k[1]); $a = 1; unset($GLOBALS['a']); unset($GLOBALS['nope']); function f() { unset($GLOBALS['zz']); unset($_GET['a']['b']); } f(); var_dump(isset($a)); echo "done\n";"##, r##"Warning: Undefined variable $x in Command line code on line 1

Warning: Undefined variable $y in Command line code on line 1

Warning: Undefined variable $w in Command line code on line 1

Warning: Undefined variable $v in Command line code on line 1

Warning: Undefined variable $q in Command line code on line 1

Warning: Undefined variable $loc in Command line code on line 1
bool(false)
done"##, 0);
}

#[test]
fn class_operand_judged_before_the_method_name() {
    check(r##"function t($f) { try { $f(); echo "ok\n"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $a::$b(); }); t(function() { $a = 'stdClass'; $a::$b(); }); t(function() { $a = 5; $b = 'x'; $a::$b(); }); t(function() { $a::f(); }); t(function() { $a = 'ArrayObject'; $b = 'nope'; $a::$b(); }); class K { static function m() { echo "m\n"; } } t(function() { $a = 'K'; $b = 'm'; $a::$b(); });"##, r##"Warning: Undefined variable $a in Command line code on line 1
Error: Class name must be a valid object or a string

Warning: Undefined variable $b in Command line code on line 1
Error: Method name must be a string
Error: Class name must be a valid object or a string

Warning: Undefined variable $a in Command line code on line 1
Error: Class name must be a valid object or a string
Error: Call to undefined method ArrayObject::nope()
m
ok"##, 0);
}

#[test]
fn static_member_of_closure_and_generator() {
    check(r##"function t($f) { try { var_dump($f()); } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(fn() => Closure::$x); t(function() { $x = 'closure'; return $x::$x; }); t(fn() => Generator::$x); t(fn() => isset(Closure::$x)); t(fn() => Closure::$x ?? 'd'); t(fn() => class_exists('Closure')); t(fn() => (function() {}) instanceof Closure); t(fn() => Closure::fromCallable('strlen')('abc')); t(fn() => Closure::$x);"##, r##"Error: Access to undeclared static property Closure::$x
Error: Access to undeclared static property Closure::$x
Error: Access to undeclared static property Generator::$x
bool(false)
string(1) "d"
bool(true)
bool(true)
int(3)
Error: Access to undeclared static property Closure::$x"##, 0);
}

#[test]
fn append_by_reference_fails_before_the_notice() {
    check(r##"function val() { return 42; } $arr = [PHP_INT_MAX => "foo"]; try { var_dump($arr[] =& val()); } catch (Error $e) { echo $e->getMessage(), "\n"; } var_dump(count($arr)); $ok = []; var_dump($ok[] =& val()); $o2 = []; $o2['k'] =& val(); var_dump($o2);"##, r##"Cannot add element to the array as the next element is already occupied
int(1)

Notice: Only variables should be assigned by reference in Command line code on line 1
int(42)

Notice: Only variables should be assigned by reference in Command line code on line 1
array(1) {
  ["k"]=>
  int(42)
}"##, 0);
}

#[test]
fn string_offset_as_object_says_nothing_else() {
    check(r##"$str = "x"; foreach ([function() use (&$str) { ++$str[0]->bar; }, function() use (&$str) { --$str[0]->bar; }, function() use (&$str) { $str[0]->bar++; }, function() use (&$str) { $str[0]->bar--; }, function() use (&$str) { $str[0]->bar .= 'x'; }] as $f) { try { $f(); echo "ok\n"; } catch (Error $e) { echo $e->getMessage(), "\n"; } } $o = new stdClass; $o->p = null; $o->p--; var_dump($o);"##, r##"Cannot use string offset as an object
Cannot use string offset as an object
Cannot use string offset as an object
Cannot use string offset as an object
Cannot use string offset as an object

Warning: Decrement on type null has no effect, this will change in the next major version of PHP in Command line code on line 1
object(stdClass)#4 (1) {
  ["p"]=>
  NULL
}"##, 0);
}

#[test]
fn value_given_to_a_by_reference_builtin_through_call_user_func() {
    check(r##"call_user_func_array("str_replace", ["a", "b", "c", new stdClass]); call_user_func("str_replace", "a", "b", "c", 5); call_user_func_array("str_ireplace", ["a", "b", "c", 1]); var_dump(call_user_func_array("str_replace", ["a", "b", "aa"])); $c = 0; var_dump(call_user_func_array("str_replace", ["a", "b", "aa", &$c]), $c); $f = 'str_replace'; var_dump($f(...["a", "b", "aa", 4])); var_dump(str_replace("a", "b", "aa", $d), $d);"##, r##"Warning: str_replace(): Argument #4 ($count) must be passed by reference, value given in Command line code on line 1

Warning: str_replace(): Argument #4 ($count) must be passed by reference, value given in Command line code on line 1

Warning: str_ireplace(): Argument #4 ($count) must be passed by reference, value given in Command line code on line 1
string(2) "bb"
string(2) "bb"
int(2)
string(2) "bb"
string(2) "bb"
int(2)"##, 0);
}

#[test]
fn static_call_returned_by_a_by_reference_function() {
    check(r##"class P { static $s = 1; public static function Get() { return 5; } public static function &R() { return self::$s; } } class C extends P { public static function &a() { return C::Get(); } public static function &b() { return parent::Get(); } public static function &c() { return P::R(); } public static function &d() { return parent::R(); } public static function &e() { return static::R(); } public static function &Get() { return parent::Get(); } public static function &h() { $n = 'R'; return P::$n(); } public static function &i() { return strlen("abc"); } } foreach (['a', 'b', 'c', 'd', 'e', 'h', 'i'] as $m) { echo "$m:\n"; var_dump(C::$m()); }"##, r##"a:

Notice: Only variable references should be returned by reference in Command line code on line 1
int(5)
b:

Notice: Only variable references should be returned by reference in Command line code on line 1
int(5)
c:
int(1)
d:
int(1)
e:
int(1)
h:
int(1)
i:

Notice: Only variable references should be returned by reference in Command line code on line 1
int(3)"##, 0);
}

#[test]
fn parse_error_tails_after_namespace() {
    check(r##"foreach (['var_dump(new namespace::$foo);', '$x = new namespace;', '$x = new namespace();', 'namespace::f();', '$x = namespace::$foo;', 'echo namespace;', 'f(1, new namespace);'] as $c) { try { eval($c); echo "ok\n"; } catch (ParseError $e) { echo $e->getMessage(), "\n"; } }"##, r##"syntax error, unexpected token "namespace", expecting ":"
syntax error, unexpected token "namespace", expecting "class"
syntax error, unexpected token "namespace", expecting "class"
syntax error, unexpected token "::", expecting "{"
syntax error, unexpected token "namespace"
syntax error, unexpected token "namespace"
syntax error, unexpected token "namespace", expecting ":""##, 0);
}
