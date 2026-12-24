//! S-195, lot 41: first-class callables of self/static in eval, class-constant visibility on C::X, #[Deprecated] on magic methods and destructors, the CLI entries of $_SERVER, __isset before __get on a computed name under ??, named arguments by reference, references through dynamic calls, the line of an undefined argument, -> on non-enums in constant expressions.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn eval_fcc_self() {
    check(r##"class A { static function m(){ return 7; } function t(){ return eval('return self::m(...);'); } function u(){ return eval('return static::m(...);'); } } var_dump((new A)->t()(), (new A)->u()());"##, r##"int(7)
int(7)"##, 0);
}

#[test]
fn closure_fcc_static() {
    check(r##"class A { static function m(){ return 7; } function t(){ return (function(){ return self::m(...); })(); } } var_dump((new A)->t()());"##, r##"int(7)"##, 0);
}

#[test]
fn const_private_hidden() {
    check(r##"class A { private const P = 1; protected const Q = 2; static function own(){ return self::P + static::Q; } } class B extends A { static function t(){ try { return A::P; } catch (Error $e) { return $e->getMessage(); } } static function q(){ return A::Q + parent::Q; } } var_dump(A::own(), B::t(), B::q()); try { echo A::Q; } catch (Error $e) { echo $e->getMessage(), "\n"; } try { echo A::P; } catch (Error $e) { echo $e->getMessage(); }"##, r##"int(3)
string(35) "Cannot access private constant A::P"
int(4)
Cannot access protected constant A::Q
Cannot access private constant A::P"##, 0);
}

#[test]
fn const_private_child_lookup() {
    check(r##"class A { private const P = 1; static function viaChild(){ try { return B::P; } catch (Error $e) { return $e->getMessage(); } } } class B extends A {} var_dump(A::viaChild()); $f = function(){ return A::P; }; try { $f(); } catch (Error $e) { echo $e->getMessage(), "\n"; } var_dump(Closure::bind($f, null, A::class)());"##, r##"string(23) "Undefined constant B::P"
Cannot access private constant A::P
int(1)"##, 0);
}

#[test]
fn const_reflection_private() {
    check(r##"class A { private const P = 1; protected const Q = 2; } $r = new ReflectionClass('A'); var_dump($r->getConstant('P'), $r->getConstants());"##, r##"int(1)
array(2) {
  ["P"]=>
  int(1)
  ["Q"]=>
  int(2)
}"##, 0);
}

#[test]
fn deprecated_magic_props() {
    check(r##"class K { #[\Deprecated("m")] function __get($n){ return 1; } #[\Deprecated] function __set($n,$v){} #[\Deprecated] function __isset($n){ return true; } #[\Deprecated] function __unset($n){} } $k=new K; $k->w; $k->w=1; isset($k->w); unset($k->w); $k->w ?? 1; echo "end";"##, r##"Deprecated: Method K::__get() is deprecated, m in Command line code on line 1

Deprecated: Method K::__set() is deprecated in Command line code on line 1

Deprecated: Method K::__isset() is deprecated in Command line code on line 1

Deprecated: Method K::__unset() is deprecated in Command line code on line 1

Deprecated: Method K::__isset() is deprecated in Command line code on line 1

Deprecated: Method K::__get() is deprecated, m in Command line code on line 1
end"##, 0);
}

#[test]
fn deprecated_destructor() {
    check(r##"class D { #[\Deprecated("conv")] function __destruct(){ echo "dtor\n"; } } $d=new D; $d=null; echo "mid\n"; set_error_handler(function($n,$s){ throw new ErrorException($s); }); try { $d=new D; $d=null; } catch (Exception $e) { echo "Caught: ", $e->getMessage(), "\n"; } function scope(){ $d=new D; } try { scope(); } catch (Exception $e) { echo "C: ", $e->getMessage(), "\n"; } echo "fin";"##, r##"Deprecated: Method D::__destruct() is deprecated, conv in Command line code on line 1
dtor
mid
Caught: Method D::__destruct() is deprecated, conv
C: Method D::__destruct() is deprecated, conv
fin"##, 0);
}

#[test]
fn server_cli_keys() {
    check(r##"var_dump(is_int($_SERVER['REQUEST_TIME']), is_float($_SERVER['REQUEST_TIME_FLOAT']), abs($_SERVER['REQUEST_TIME'] - time()) < 5, $_SERVER['DOCUMENT_ROOT'], $_SERVER['PATH_TRANSLATED'] === $_SERVER['SCRIPT_FILENAME'], array_slice(array_keys($_SERVER), -9));"##, r##"bool(true)
bool(true)
bool(true)
string(0) ""
bool(true)
array(9) {
  [0]=>
  string(8) "PHP_SELF"
  [1]=>
  string(11) "SCRIPT_NAME"
  [2]=>
  string(15) "SCRIPT_FILENAME"
  [3]=>
  string(15) "PATH_TRANSLATED"
  [4]=>
  string(13) "DOCUMENT_ROOT"
  [5]=>
  string(18) "REQUEST_TIME_FLOAT"
  [6]=>
  string(12) "REQUEST_TIME"
  [7]=>
  string(4) "argv"
  [8]=>
  string(4) "argc"
}"##, 0);
}

#[test]
fn coalesce_dyn_isset() {
    check(r##"class T { function __isset($x){ echo "isset($x)\n"; return $x !== 'no'; } function __get($x){ echo "get($x)\n"; return $x === 'nul' ? null : 42; } } $o=new T; $n="foo"; var_dump($o->$n ?? 12); $n="no"; var_dump($o->$n ?? 12); $n="nul"; var_dump($o->$n ?? 12); var_dump($o->{"a"."b"} ?? 1); class P { public $d = 5; private $h = 6; } $p = new P; $n='d'; var_dump($p->$n ?? 0); $n='h'; var_dump($p->$n ?? 0); $q=null; var_dump($q->$n ?? 'nb');"##, r##"isset(foo)
get(foo)
int(42)
isset(no)
int(12)
isset(nul)
get(nul)
int(12)
isset(ab)
get(ab)
int(42)
int(5)
int(0)
string(2) "nb""##, 0);
}

#[test]
fn coalesce_dyn_global_write() {
    check(r##"class T { function __isset($x){ $GLOBALS["name"]=24; return true; } function __get($x){ return 42; } } $o=new T; $name="foo"; var_dump($o->$name ?? 12); var_dump($name);"##, r##"int(42)
int(24)"##, 0);
}

#[test]
fn named_ref_variadic() {
    check(r##"function t2(&...$refs){ foreach($refs as &$r) $r++; } $x=0;$y=0; t2(x:$x,y:$y); var_dump($x,$y); $x=0;$y=0; t2($x,y:$y); var_dump($x,$y); $a=[1,2]; t2(k: $a[0], z: $a[1]); var_dump($a); function v(...$vals){ foreach($vals as &$r) $r++; } $q=1; v(k: $q); var_dump($q);"##, r##"int(1)
int(1)
int(1)
int(1)
array(2) {
  [0]=>
  int(2)
  [1]=>
  int(3)
}
int(1)"##, 0);
}

#[test]
fn named_ref_places() {
    check(r##"function t3(&$a=null,$b=null,&$c=null){ $a++; $b++; $c++; } class O { public $p = 0; public static $s = 0; public $arr = [0]; } $o = new O; t3(c: $o->p, a: O::$s); var_dump($o->p, O::$s); t3(a: $o->arr[0], c: $undef); var_dump($o->arr, $undef); t3(c: $new['k']['j']); var_dump($new); $v=[0,0,0]; t3(c:$v[2],a:$v[0]); echo implode(' ',$v);"##, r##"int(1)
int(1)
array(1) {
  [0]=>
  int(1)
}
int(1)
array(1) {
  ["k"]=>
  array(1) {
    ["j"]=>
    int(1)
  }
}
1 0 1"##, 0);
}

#[test]
fn named_ref_refused() {
    check(r##"function t3(&$a=null,$b=null,&$c=null){ $a++; } function g(){ return 5; } t3(a: g()); echo "after\n"; try { t3(a: 1+2); } catch (Error $e) { echo $e->getMessage(), "\n"; } try { t3(b: 1, c: 1+2); } catch (Error $e) { echo $e->getMessage(), "\n"; } function t2($x=0, &...$r){} try { t2(k: 1+2); } catch (Error $e) { echo $e->getMessage(), "\n"; } $v=1; try { t3($v, a: 2); } catch (Error $e) { echo $e->getMessage(); }"##, r##"Notice: Only variables should be passed by reference in Command line code on line 1
after
t3(): Argument #1 ($a) could not be passed by reference
t3(): Argument #3 ($c) could not be passed by reference
t2(): Argument #2 could not be passed by reference
Named parameter $a overwrites previous argument"##, 0);
}

#[test]
fn assign_ref_dyn_call() {
    check(r##"function &id(&$x){ return $x; } $f='id'; $a=1; $b=&$f($a); $b=9; var_dump($a); $arr=[1,2]; $c=&$f($arr[1]); $c=7; var_dump($arr); $o=new stdClass; $d=&$f($o->p); $d=7; var_dump($o); $cl=function &(&$a){ return $a; }; $z=1; $e=&$cl($z); $e=2; var_dump($z); class C2 { function &__invoke(&$a){ return $a; } } $x=new C2; $w=1; $g=&$x($w); $g=2; var_dump($w);"##, r##"int(9)
array(2) {
  [0]=>
  int(1)
  [1]=>
  &int(7)
}
object(stdClass)#1 (1) {
  ["p"]=>
  &int(7)
}
int(2)
int(2)"##, 0);
}

#[test]
fn assign_ref_value_keeps_alias() {
    check(r##"function val($x){ return $x; } $f='val'; $a=1; $b=&$a; $b=&$f($a); $b=9; var_dump($a); $c=fn($v)=>$v+1; $z=1; $y=&$z; $y=&$c($z); var_dump($y,$z);"##, r##"Notice: Only variables should be assigned by reference in Command line code on line 1
int(9)

Notice: Only variables should be assigned by reference in Command line code on line 1
int(2)
int(2)"##, 0);
}

#[test]
fn undefined_arg_line() {
    check(r##"function val($x){ return $x; }
$f='val';
$f($u1);
$c = function($x){ return 1; };
$c($u4);
$b = &$f($u3);
call_user_func($f, $u7);"##, r##"Warning: Undefined variable $u1 in Command line code on line 3

Warning: Undefined variable $u4 in Command line code on line 5

Warning: Undefined variable $u3 in Command line code on line 6

Notice: Only variables should be assigned by reference in Command line code on line 6

Warning: Undefined variable $u7 in Command line code on line 7"##, 0);
}

#[test]
fn const_expr_prop_enum() {
    check(r##"enum E: string { case A = 'a'; const N = self::A->name; const V = self::A->value; } class A { const P = E::A->value; public $d = E::A->name; } const OK1 = E::A->value; const OK2 = E::A?->name; var_dump(OK1, OK2, E::N, E::V, A::P, (new A)->d); function f1($p = E::A->value) { static $s = E::A->name; return $p.$s; } var_dump(f1());"##, r##"string(1) "a"
string(1) "A"
string(1) "A"
string(1) "a"
string(1) "a"
string(1) "A"
string(2) "aA""##, 0);
}

#[test]
fn const_expr_prop_refused() {
    check(r##"class A { public $prop = 42; } const O = new A(); function t($n, $f) { try { $f(); echo "$n no error\n"; } catch (Error $e) { echo "$n: ", $e->getMessage(), "\n"; } } function g1($p = (new A)->prop) {} t('param', fn() => g1()); function g2($p = O->prop) {} t('const', fn() => g2()); function g3($p = O?->prop) {} t('nullsafe', fn() => g3()); function g4() { static $s = (new A)->prop; return $s; } t('static', fn() => g4()); class B { const C = O->prop; public $q = O->prop; public static $sq = O->prop; } t('classconst', fn() => B::C); t('propdefault', fn() => new B); t('staticprop', fn() => B::$sq); const NUL = null; function g5($p = NUL?->prop) { var_dump($p); } t('null', fn() => g5()); const X = (new A)->prop;"##, r##"param: Fetching properties on non-enums in constant expressions is not allowed
const: Fetching properties on non-enums in constant expressions is not allowed
nullsafe: Fetching properties on non-enums in constant expressions is not allowed
static no error
classconst: Fetching properties on non-enums in constant expressions is not allowed
propdefault: Fetching properties on non-enums in constant expressions is not allowed
staticprop: Fetching properties on non-enums in constant expressions is not allowed
NULL
null no error

Fatal error: Uncaught Error: Fetching properties on non-enums in constant expressions is not allowed in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn const_expr_prop_name_first() {
    check(r##"class A { public $prop = 42; } class Printer { function __construct() { echo "Printer\n"; } } const A_prop = (new A)->{new Printer ? 'printer' : null};"##, r##"Printer

Fatal error: Uncaught Error: Fetching properties on non-enums in constant expressions is not allowed in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn deprecated_magic_calls() {
    check(r##"class K { #[\Deprecated] function __call($n,$a){ return $n; } #[\Deprecated(since: "1.2")] static function __callStatic($n,$a){ return $n; } } $k=new K; $k->zz(); K::q(); call_user_func([$k,'viaCuf']); call_user_func('K::st'); $k->__call('x',[]); echo "end";"##, r##"Deprecated: Method K::zz() is deprecated in Command line code on line 1

Deprecated: Method K::q() is deprecated since 1.2 in Command line code on line 1

Deprecated: Method K::viaCuf() is deprecated in Command line code on line 1

Deprecated: Method K::st() is deprecated since 1.2 in Command line code on line 1

Deprecated: Method K::__call() is deprecated in Command line code on line 1
end"##, 0);
}
