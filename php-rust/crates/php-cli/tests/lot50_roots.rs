//! S-195, lot 50: a trait named where Zend reads its class entry (static members, callables, Reflection), class_alias() of a trait, the static variables of a trait method per using class, the receiver of ReflectionMethod::invoke().
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn trait_static_call() {
    check(r##"set_error_handler(function ($n, $m) { echo "[$n:$m]\n"; return true; });
trait T { public static $sp = 1; public $ip = 2; const C = 3; private static $priv = 9;
  public static function sm($a = 1) { return [__CLASS__, __METHOD__, self::class, static::class, get_called_class(), $a]; }
  public function im() { return 1; } private static function ps() { return 'ps'; }
  public static function counter() { static $n = 0; return ++$n; } }
class U { use T; }
try { var_dump(T::sm()); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { var_dump(T::sm(5)[5]); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { T::im(); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { T::nope(); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { T::ps(); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { $n = 'T'; var_dump($n::sm()[0]); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { var_dump(T::counter(), T::counter(), U::counter()); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
"##, r##"[8192:Calling static trait method T::sm is deprecated, it should only be called on a class using the trait]
array(6) {
  [0]=>
  string(1) "T"
  [1]=>
  string(5) "T::sm"
  [2]=>
  string(1) "T"
  [3]=>
  string(1) "T"
  [4]=>
  string(1) "T"
  [5]=>
  int(1)
}
[8192:Calling static trait method T::sm is deprecated, it should only be called on a class using the trait]
int(5)
[8192:Calling static trait method T::im is deprecated, it should only be called on a class using the trait]
Error: Non-static method T::im() cannot be called statically
Error: Call to undefined method T::nope()
Error: Call to private method T::ps() from global scope
[8192:Calling static trait method T::sm is deprecated, it should only be called on a class using the trait]
string(1) "T"
[8192:Calling static trait method T::counter is deprecated, it should only be called on a class using the trait]
[8192:Calling static trait method T::counter is deprecated, it should only be called on a class using the trait]
int(1)
int(2)
int(1)"##, 0);
}

#[test]
fn trait_static_call_magic() {
    check(r##"set_error_handler(function ($n, $m) { throw new ErrorException($m); });
trait Foo { public static function __callStatic($m, $a) { var_dump($m); } }
try { Foo::bar(); } catch (ErrorException $e) { echo $e->getMessage(), "\n"; }
restore_error_handler();
set_error_handler(function ($n, $m) { echo "[$n:$m]\n"; return true; });
Foo::baz();
"##, r##"Calling static trait method Foo::bar is deprecated, it should only be called on a class using the trait
[8192:Calling static trait method Foo::baz is deprecated, it should only be called on a class using the trait]
string(3) "baz""##, 0);
}

#[test]
fn trait_static_prop() {
    check(r##"set_error_handler(function ($n, $m) { echo "[$n:$m]\n"; return true; });
trait T { public static $sp = 1; public $ip = 2; const C = 3; private static $priv = 9;
  public static function sm($a = 1) { return [__CLASS__, __METHOD__, self::class, static::class, get_called_class(), $a]; }
  public function im() { return 1; } private static function ps() { return 'ps'; }
  public static function counter() { static $n = 0; return ++$n; } }
class U { use T; }
try { var_dump(T::$sp); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { T::$sp = 5; var_dump(T::$sp, U::$sp); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { var_dump(T::$nope); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { var_dump(T::$priv); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { var_dump(T::$ip); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { $n = 'T'; var_dump($n::$sp); var_dump(isset(T::$sp), isset(T::$zz)); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { T::$sp .= 'x'; var_dump(T::$sp); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
"##, r##"[8192:Accessing static trait property T::$sp is deprecated, it should only be accessed on a class using the trait]
int(1)
[8192:Accessing static trait property T::$sp is deprecated, it should only be accessed on a class using the trait]
[8192:Accessing static trait property T::$sp is deprecated, it should only be accessed on a class using the trait]
int(5)
int(1)
Error: Access to undeclared static property T::$nope
Error: Cannot access private property T::$priv
Error: Access to undeclared static property T::$ip
[8192:Accessing static trait property T::$sp is deprecated, it should only be accessed on a class using the trait]
int(5)
[8192:Accessing static trait property T::$sp is deprecated, it should only be accessed on a class using the trait]
bool(true)
bool(false)
[8192:Accessing static trait property T::$sp is deprecated, it should only be accessed on a class using the trait]
[8192:Accessing static trait property T::$sp is deprecated, it should only be accessed on a class using the trait]
string(2) "5x""##, 0);
}

#[test]
fn trait_not_a_class() {
    check(r##"set_error_handler(function ($n, $m) { echo "[$n:$m]\n"; return true; });
trait T { public static $sp = 1; public $ip = 2; const C = 3; private static $priv = 9;
  public static function sm($a = 1) { return [__CLASS__, __METHOD__, self::class, static::class, get_called_class(), $a]; }
  public function im() { return 1; } private static function ps() { return 'ps'; }
  public static function counter() { static $n = 0; return ++$n; } }
class U { use T; }
T::sm(); T::$sp;
try { var_dump(class_exists('T'), trait_exists('T'), interface_exists('T'), in_array('T', get_declared_classes()), in_array('T', get_declared_traits()), new U instanceof T, is_subclass_of('U', 'T'), get_parent_class('T'), class_implements('T')); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { new T; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { var_dump(T::C); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { function f(T $x) {} f(new U); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { var_dump((new ReflectionClass('U'))->getTraitNames(), U::sm()[0], U::$sp, get_class_vars('U')); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
"##, r##"[8192:Calling static trait method T::sm is deprecated, it should only be called on a class using the trait]
[8192:Accessing static trait property T::$sp is deprecated, it should only be accessed on a class using the trait]
bool(false)
bool(true)
bool(false)
bool(false)
bool(true)
bool(false)
bool(false)
bool(false)
array(0) {
}
Error: Cannot instantiate trait T
Error: Cannot access trait constant T::C directly
TypeError: f(): Argument #1 ($x) must be of type T, U given, called in Command line code on line 11
array(1) {
  [0]=>
  string(1) "T"
}
string(1) "U"
int(1)
array(2) {
  ["ip"]=>
  int(2)
  ["sp"]=>
  int(1)
}"##, 0);
}

#[test]
fn trait_callables() {
    check(r##"set_error_handler(function ($n, $m) { echo "[$n:$m]\n"; return true; });
trait T { public static $sp = 1; public $ip = 2; const C = 3; private static $priv = 9;
  public static function sm($a = 1) { return [__CLASS__, __METHOD__, self::class, static::class, get_called_class(), $a]; }
  public function im() { return 1; } private static function ps() { return 'ps'; }
  public static function counter() { static $n = 0; return ++$n; } }
class U { use T; }
try { var_dump(call_user_func('T::sm')[1], call_user_func(['T', 'sm'])[1]); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { var_dump(is_callable('T::sm'), is_callable(['T', 'im']), is_callable(['T', 'sm']), is_callable('T::nope')); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { var_dump(array_map('T::counter', [1, 2])); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { $f = T::sm(...); var_dump($f()[0]); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { $f = Closure::fromCallable('T::sm'); var_dump($f()[1]); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { var_dump(method_exists('T', 'sm'), method_exists('T', 'ps'), method_exists('T', 'zz'), property_exists('T', 'sp'), property_exists('T', 'ip'), property_exists('T', 'zz')); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
"##, r##"string(5) "T::sm"
string(5) "T::sm"
bool(true)
bool(false)
bool(true)
bool(false)
array(2) {
  [0]=>
  int(1)
  [1]=>
  int(2)
}
[8192:Calling static trait method T::sm is deprecated, it should only be called on a class using the trait]
string(1) "T"
string(5) "T::sm"
bool(true)
bool(true)
bool(false)
bool(true)
bool(true)
bool(false)"##, 0);
}

#[test]
fn trait_reflection_members() {
    check(r##"set_error_handler(function ($n, $m) { echo "[$n:$m]\n"; return true; });
trait T { public static $sp = 1; public $ip = 2; const C = 3; private static $priv = 9;
  public static function sm($a = 1) { return [__CLASS__, __METHOD__, self::class, static::class, get_called_class(), $a]; }
  public function im() { return 1; } private static function ps() { return 'ps'; }
  public static function counter() { static $n = 0; return ++$n; } }
class U { use T; }
$r = new ReflectionClass('T');
try { var_dump(array_map(fn($m) => $m->class . '::' . $m->name, $r->getMethods()), array_map(fn($p) => $p->class . '::' . $p->name, $r->getProperties())); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { var_dump($r->hasMethod('sm'), $r->hasMethod('zz'), $r->hasProperty('ip'), $r->getProperty('ip')->getDefaultValue(), $r->getMethod('im')->isAbstract(), $r->getMethod('sm')->isStatic(), $r->getStaticProperties(), $r->getDefaultProperties()); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { var_dump($r->getConstants(), $r->getConstant('C'), $r->hasConstant('C'), $r->hasConstant('Z'), (new ReflectionClassConstant('T', 'C'))->getValue(), $r->getReflectionConstant('C')->getDeclaringClass()->getName()); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { var_dump((new ReflectionMethod('T', 'sm'))->invoke(null)[0], $r->getMethod('sm')->getClosure()()[1], (new ReflectionProperty('T', 'ip'))->class, (new ReflectionClass('U'))->getMethod('sm')->class); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { var_dump($r->isTrait(), $r->isInstantiable(), $r->isAbstract(), $r->getModifiers(), $r->isInterface(), $r->isFinal(), $r->getName(), $r->getStartLine(), $r->getEndLine()); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { $r->newInstanceWithoutConstructor(); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { $r->getMethod('zz'); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
"##, r##"array(4) {
  [0]=>
  string(5) "T::sm"
  [1]=>
  string(5) "T::im"
  [2]=>
  string(5) "T::ps"
  [3]=>
  string(10) "T::counter"
}
array(3) {
  [0]=>
  string(5) "T::sp"
  [1]=>
  string(5) "T::ip"
  [2]=>
  string(7) "T::priv"
}
bool(true)
bool(false)
bool(true)
int(2)
bool(false)
bool(true)
array(2) {
  ["sp"]=>
  int(1)
  ["priv"]=>
  int(9)
}
array(3) {
  ["sp"]=>
  int(1)
  ["priv"]=>
  int(9)
  ["ip"]=>
  int(2)
}
array(1) {
  ["C"]=>
  int(3)
}
int(3)
bool(true)
bool(false)
int(3)
string(1) "T"
string(1) "T"
string(5) "T::sm"
string(1) "T"
string(1) "U"
bool(true)
bool(false)
bool(false)
int(0)
bool(false)
bool(false)
string(1) "T"
int(2)
int(5)
Error: Cannot instantiate trait T
ReflectionException: Method T::zz() does not exist"##, 0);
}

#[test]
fn trait_reflection_export() {
    check(r##"trait T0 { }
trait T1 { const C = 1; public static $s = 2; public $p; }
echo new ReflectionClass('T0'), new ReflectionClass('T1');
"##, r##"Trait [ <user> trait T0 ] {
  @@ Command line code 1-1

  - Constants [0] {
  }

  - Static properties [0] {
  }

  - Static methods [0] {
  }

  - Properties [0] {
  }

  - Methods [0] {
  }
}
Trait [ <user> trait T1 ] {
  @@ Command line code 2-2

  - Constants [1] {
    Constant [ public int C ] { 1 }
  }

  - Static properties [1] {
    Property [ public static $s = 2 ]
  }

  - Static methods [0] {
  }

  - Properties [1] {
    Property [ public $p = NULL ]
  }

  - Methods [0] {
  }
}"##, 0);
}

#[test]
fn trait_class_alias() {
    check(r##"set_error_handler(function ($n, $m) { echo "[$n:$m]\n"; return true; });
trait T { public static function f() { return 1; } }
var_dump(class_alias('T', 'A'));
foreach (get_declared_traits() as $n) { if (strlen($n) == 1) { echo $n; } }
echo "\n";
var_dump(trait_exists('A'), class_exists('A'), class_alias('Nope', 'B'), class_alias('T', 'A'));
class C { use A; }
var_dump(C::f());
"##, r##"bool(true)
Ta
[2:Class "Nope" not found]
[2:Cannot redeclare trait A (previously declared in Command line code:2)]
bool(true)
bool(false)
bool(false)
bool(false)
int(1)"##, 0);
}

#[test]
fn trait_static_vars_per_class() {
    check(r##"trait Cn { public function inc() { static $c = 0; return ++$c; } public static function s() { static $v = 10; return ++$v; }
  public function cl() { $f = function () { static $z = 0; return ++$z; }; return $f(); } }
class A1 { use Cn; } class A2 { use Cn; } class A3 extends A1 {} class A4 { use Cn { inc as inc2; s as public s2; } }
trait Cn2 { use Cn; } class A5 { use Cn2; }
$a = new A1; $b = new A2; $c = new A3; $d = new A4; $e = new A5;
var_dump($a->inc(), $a->inc(), $b->inc(), $c->inc(), $d->inc(), $d->inc2(), $d->inc2(), $e->inc(), A1::s(), A2::s(), A3::s(), A4::s(), A4::s2(), A5::s());
var_dump((new ReflectionMethod('A1', 'inc'))->getStaticVariables(), (new ReflectionMethod('A2', 'inc'))->getStaticVariables());
var_dump($a->cl(), $b->cl(), $a->cl());
"##, r##"int(1)
int(2)
int(1)
int(3)
int(1)
int(1)
int(2)
int(1)
int(11)
int(11)
int(12)
int(11)
int(11)
int(11)
array(1) {
  ["c"]=>
  int(3)
}
array(1) {
  ["c"]=>
  int(1)
}
int(1)
int(1)
int(1)"##, 0);
}

#[test]
fn trait_static_vars_units() {
    check(r##"trait Tx { public static function n() { static $i = 0; return ++$i; } }
class P1 { use Tx; }
eval('class P2 { use Tx; } class P3 { use Tx { n as m; } }');
var_dump(P1::n(), P2::n(), P3::n(), P3::m(), P1::n(), P2::n(), P3::m());
"##, r##"int(1)
int(1)
int(1)
int(1)
int(2)
int(2)
int(2)"##, 0);
}

#[test]
fn reflection_invoke_receiver() {
    check(r##"class A { function f() { return 'A.f'; } static function s() { return 's'; } } class B {} class A2 extends A {}
trait T { function tm() { return 'tm'; } } class U { use T; }
foreach ([[new B], [new A2], [null]] as [$o]) { try { var_dump((new ReflectionMethod('A', 'f'))->invoke($o)); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
try { var_dump((new ReflectionMethod('A', 's'))->invoke(new B), (new ReflectionMethod('A', 's'))->invoke(null)); var_dump((new ReflectionMethod('A', 'f'))->invokeArgs(new B, [])); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { var_dump((new ReflectionMethod('U', 'tm'))->invoke(new U)); var_dump((new ReflectionMethod('T', 'tm'))->invoke(new U)); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
"##, r##"ReflectionException: Given object is not an instance of the class this method was declared in
string(3) "A.f"
ReflectionException: Trying to invoke non static method A::f() without an object
string(1) "s"
string(1) "s"
ReflectionException: Given object is not an instance of the class this method was declared in
string(2) "tm"
ReflectionException: Given object is not an instance of the class this method was declared in"##, 0);
}
