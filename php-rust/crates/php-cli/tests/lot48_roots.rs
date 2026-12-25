//! S-195, lot 48: Reflection — getProperties (order, static properties, filter), setValue with one argument, default values, ReflectionAttribute::getTarget/isRepeated, the engine members of enums and the attributes of their cases, Closure::__invoke, the attributes of a closure's parameters; a virtual property is judged on the hook body alone and an abstract property is a contract with no storage.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn get_properties_order_statics_filter() {
    check(r##"class P { public $a; public static $sa = 1; protected $b; private $c; private static $sc; } class Q extends P { public $d; public static $sd; protected static $se; private $f; public readonly int $g; }
$r = new ReflectionClass('Q'); $f = fn($l) => implode(',', array_map(fn($p) => $p->class . '::' . $p->name, $l));
echo $f($r->getProperties()), "\n"; foreach ([1, 2, 4, 16, 128, 1|16, 2|4, 0, 32] as $m) echo $m, ': ', $f($r->getProperties($m)), "\n"; echo $f((new ReflectionClass('P'))->getProperties()), "\n";
var_dump($r->hasProperty('sa'), $r->hasProperty('sc'), $r->getProperty('sa')->isStatic(), (new ReflectionObject(new Q))->getProperties(16)[0]->name);"##, r##"Q::d,Q::sd,Q::se,Q::f,Q::g,P::a,P::sa,P::b
1: Q::d,Q::sd,Q::g,P::a,P::sa
2: Q::se,P::b
4: Q::f
16: Q::sd,Q::se,P::sa
128: Q::g
17: Q::d,Q::sd,Q::se,Q::g,P::a,P::sa
6: Q::se,Q::f,P::b
0: 
32: 
P::a,P::sa,P::b,P::c,P::sc
bool(true)
bool(false)
bool(true)
string(2) "sd""##, 0);
}

#[test]
fn set_value_single_argument() {
    check(r##"class P { public $a; public static $sa = 1; } set_error_handler(function($n, $m) { echo "[$n:$m]\n"; return true; }); $p = new ReflectionProperty('P', 'sa'); $p->setValue(9); var_dump(P::$sa); $p->setValue(null, 10); var_dump(P::$sa);
try { (new ReflectionProperty('P', 'a'))->setValue(5); } catch (Throwable $e) { echo get_class($e), ':', $e->getMessage(), "\n"; }"##, r##"[8192:Calling ReflectionProperty::setValue() with a single argument is deprecated]
int(9)
int(10)
ArgumentCountError:ReflectionProperty::setValue() expects exactly 2 arguments, 1 given"##, 0);
}

#[test]
fn default_value_of_properties() {
    check(r##"set_error_handler(function($n, $m) { echo "[$n:$m]\n"; return true; }); class T { public $v { get => 1; } public $w = 2 { get => $this->w; } public static $s; public static int $t; public static $u = 4; public int $x = 5; public int $f; function __construct(public $a = 42, public int $b = 1, public $c = 3 { get => 1; }) {} }
foreach (['v','w','s','t','u','x','f','a','b','c'] as $n) { $r = new ReflectionProperty('T', $n); echo $n, ':'; var_dump($r->hasDefaultValue()); var_dump($r->getDefaultValue()); }"##, r##"v:bool(false)
[8192:ReflectionProperty::getDefaultValue() for a property without a default value is deprecated, use ReflectionProperty::hasDefaultValue() to check if the default value exists]
NULL
w:bool(true)
int(2)
s:bool(true)
NULL
t:bool(false)
[8192:ReflectionProperty::getDefaultValue() for a property without a default value is deprecated, use ReflectionProperty::hasDefaultValue() to check if the default value exists]
NULL
u:bool(true)
int(4)
x:bool(true)
int(5)
f:bool(false)
[8192:ReflectionProperty::getDefaultValue() for a property without a default value is deprecated, use ReflectionProperty::hasDefaultValue() to check if the default value exists]
NULL
a:bool(true)
NULL
b:bool(false)
[8192:ReflectionProperty::getDefaultValue() for a property without a default value is deprecated, use ReflectionProperty::hasDefaultValue() to check if the default value exists]
NULL
c:bool(false)
[8192:ReflectionProperty::getDefaultValue() for a property without a default value is deprecated, use ReflectionProperty::hasDefaultValue() to check if the default value exists]
NULL"##, 0);
}

#[test]
fn attribute_target_and_repeated() {
    check(r##"#[Attribute] class A1 {}
#[A1] class C { #[A1] const K = 1; #[A1] public $p; #[A1] function m(#[A1] $x) {} }
#[A1] function f() {}
$l = [new ReflectionClass('C'), new ReflectionClassConstant('C', 'K'), new ReflectionProperty('C', 'p'), new ReflectionMethod('C', 'm'), (new ReflectionMethod('C', 'm'))->getParameters()[0], new ReflectionFunction('f')];
foreach ($l as $r) { $a = $r->getAttributes()[0]; var_dump($a->getTarget(), $a->isRepeated(), $a->getName()); }
var_dump(Attribute::TARGET_CLASS, Attribute::TARGET_PARAMETER);
#[Attribute(Attribute::TARGET_ALL | Attribute::IS_REPEATABLE)] class R {} #[R, R, A1] class D {} foreach ((new ReflectionClass('D'))->getAttributes() as $a) var_dump($a->getName(), $a->isRepeated()); var_dump((new ReflectionClass('D'))->getAttributes('R')[1]->isRepeated(), (new ReflectionClass('D'))->getAttributes('A1')[0]->isRepeated());"##, r##"int(1)
bool(false)
string(2) "A1"
int(16)
bool(false)
string(2) "A1"
int(8)
bool(false)
string(2) "A1"
int(4)
bool(false)
string(2) "A1"
int(32)
bool(false)
string(2) "A1"
int(2)
bool(false)
string(2) "A1"
int(1)
int(32)
string(1) "R"
bool(true)
string(1) "R"
bool(true)
string(2) "A1"
bool(false)
bool(true)
bool(false)"##, 0);
}

#[test]
fn enum_case_attributes() {
    check(r##"#[Attribute] class EA { function __construct(public $v) {} }
enum Foo { #[EA('Bar')] case Bar; #[EA('K')] const K = 1; }
var_dump(count((new ReflectionClassConstant('Foo', 'Bar'))->getAttributes()), (new ReflectionClassConstant('Foo', 'Bar'))->getAttributes()[0]->newInstance()->v, count((new ReflectionClassConstant('Foo', 'K'))->getAttributes()), (new ReflectionEnum('Foo'))->getCase('Bar')->getAttributes()[0]->getName());"##, r##"int(1)
string(3) "Bar"
int(1)
string(2) "EA""##, 0);
}

#[test]
fn enum_engine_members() {
    check(r##"enum U { case A; } enum B: int { case A = 1; function own() {} }
foreach (['U', 'B'] as $e) { $r = new ReflectionClass($e); var_dump(array_map(fn($m) => $m->name, $r->getMethods()), array_map(fn($p) => $p->name . ':' . $p->getType() . ':' . ($p->isReadOnly() ? 'ro' : 'rw') . ':' . $p->class, $r->getProperties()), $r->hasMethod('cases'), $r->hasProperty('name'), $r->hasProperty('value')); }
var_dump((new ReflectionClass('B'))->getMethod('tryFrom')->name, (new ReflectionMethod('B', 'TRYFROM'))->name, (string)(new ReflectionProperty('B', 'value'))->getType(), (new ReflectionMethod('B', 'from'))->isStatic(), (new ReflectionMethod('U', 'cases'))->getNumberOfParameters(), (string)(new ReflectionMethod('B', 'tryFrom'))->getReturnType(), (new ReflectionMethod('B','from'))->isInternal());
var_dump((new ReflectionProperty('U', 'name'))->getValue(U::A));"##, r##"array(1) {
  [0]=>
  string(5) "cases"
}
array(1) {
  [0]=>
  string(16) "name:string:ro:U"
}
bool(true)
bool(true)
bool(false)
array(4) {
  [0]=>
  string(3) "own"
  [1]=>
  string(5) "cases"
  [2]=>
  string(4) "from"
  [3]=>
  string(7) "tryFrom"
}
array(2) {
  [0]=>
  string(16) "name:string:ro:B"
  [1]=>
  string(14) "value:int:ro:B"
}
bool(true)
bool(true)
bool(true)
string(7) "tryFrom"
string(7) "tryFrom"
string(3) "int"
bool(true)
int(0)
string(7) "?static"
bool(true)
string(1) "A""##, 0);
}

#[test]
fn enum_value_property_and_from() {
    check(r##"enum U { case A; } enum B: string { case A = 'a'; }
$p = new ReflectionProperty('B', 'value'); var_dump($p->getModifiers(), $p->isReadOnly(), $p->isPublic(), $p->hasDefaultValue(), $p->getValue(B::A), $p->isStatic(), $p->getDeclaringClass()->name, $p->hasType());
$m = new ReflectionMethod('B', 'from'); var_dump($m->getModifiers(), $m->isInternal(), $m->getFileName(), (string)$m->getParameters()[0]->getType(), $m->getParameters()[0]->name, (string)$m->getReturnType(), $m->class, $m->getDocComment());
$c = new ReflectionMethod('U', 'cases'); var_dump((string)$c->getReturnType(), $c->getModifiers()); try { new ReflectionMethod('U', 'from'); } catch (ReflectionException $e) { echo $e->getMessage(); }"##, r##"int(2177)
bool(true)
bool(true)
bool(false)
string(1) "a"
bool(false)
string(1) "B"
bool(true)
int(17)
bool(true)
bool(false)
string(10) "string|int"
string(5) "value"
string(6) "static"
string(1) "B"
bool(false)
string(5) "array"
int(17)
Method U::from() does not exist"##, 0);
}

#[test]
fn closure_invoke_method() {
    check(r##"$f = function (Traversable $a, int $b = 1) {};
$m = new ReflectionMethod($f, '__invoke'); var_dump($m->name, $m->class, $m->getNumberOfParameters(), $m->getParameters()[0]->getName(), (string)$m->getParameters()[0]->getType(), $m->isPublic(), $m->isStatic());
var_dump(method_exists($f, '__invoke'), (new ReflectionClass($f))->hasMethod('__invoke'), (new ReflectionObject($f))->getMethod('__invoke')->name);
try { new ReflectionMethod('Closure', '__invoke'); } catch (Throwable $e) { echo get_class($e), ':', $e->getMessage(), "\n"; }"##, r##"string(8) "__invoke"
string(7) "Closure"
int(2)
string(1) "a"
string(11) "Traversable"
bool(true)
bool(false)
bool(true)
bool(true)
string(8) "__invoke"
ReflectionException:Method Closure::__invoke() does not exist"##, 0);
}

#[test]
fn closure_parameter_attributes() {
    check(r##"class C1 { private const FOO = 'foo'; static function foo() { return #[A1(self::class, self::FOO)] function (#[A1(self::class, self::FOO)] $p, #[A2] $q) {}; } }
$r = new ReflectionFunction(C1::foo()); var_dump($r->getAttributes()[0]->getArguments(), $r->getParameters()[0]->getAttributes()[0]->getArguments(), $r->getParameters()[1]->getAttributes()[0]->getName(), count($r->getParameters()[1]->getAttributes('A1')));
function named(#[A3(1)] $z) {} var_dump((new ReflectionFunction(named(...)))->getParameters()[0]->getAttributes()[0]->getArguments());"##, r##"array(2) {
  [0]=>
  string(2) "C1"
  [1]=>
  string(3) "foo"
}
array(2) {
  [0]=>
  string(2) "C1"
  [1]=>
  string(3) "foo"
}
string(2) "A2"
int(0)
array(1) {
  [0]=>
  int(1)
}"##, 0);
}

#[test]
fn virtual_property_detection() {
    check(r##"class T { public $p1 { get => $this->p1; } public $p2 { get => fn() => $this->p2; } public $p3 { get => function () { return $this->p3; }; } public $p4 { get => $this->p1; } public $p5 { get {} } public $p6 { set { $this->p6 = $value; } } public $p7 { set {} } public $p8 { get => 1; set => $value; } public $p9 { get => new class { function t() { $this->p9; } }; } public $pa; public $pb { get => static fn() => 1; } public $pc { get { $n = 'pc'; return $this->$n; } } public $pe { set => $value; } public $pf { get { return isset($this->pf); } } }
foreach ((new ReflectionClass('T'))->getProperties() as $p) echo $p->name, ':', var_export($p->isVirtual(), true), ' ';"##, r##"p1:false p2:true p3:true p4:true p5:true p6:false p7:true p8:false p9:true pa:false pb:true pc:true pe:false pf:false"##, 0);
}

#[test]
fn abstract_property_contract() {
    check(r##"abstract class A { abstract public $x { get; } } class C extends A { public $x { get => 1; } }
class C2 { private $_x; public $x { get => $this->_x; } }
interface I { public $x { get; } } class C3 implements I { public $x { get => 1; } }
abstract class A4 { abstract public $x { get; set; } }
foreach (['A', 'C', 'C2', 'I', 'C3', 'A4'] as $k) { $p = new ReflectionProperty($k, 'x'); var_dump($p->isVirtual(), $p->hasHooks(), $p->isAbstract(), $p->getModifiers()); }
foreach (['C', 'C2', 'C3'] as $k) { $c = new $k; try { $c->x = 3; echo "set\n"; } catch (Error $e) { echo $e->getMessage(), "\n"; } var_dump($c); }"##, r##"bool(true)
bool(true)
bool(true)
int(577)
bool(true)
bool(true)
bool(false)
int(513)
bool(true)
bool(true)
bool(false)
int(513)
bool(true)
bool(true)
bool(true)
int(577)
bool(true)
bool(true)
bool(false)
int(513)
bool(true)
bool(true)
bool(true)
int(577)
Property C::$x is read-only
object(C)#1 (0) {
}
Property C2::$x is read-only
object(C2)#4 (1) {
  ["_x":"C2":private]=>
  NULL
}
Property C3::$x is read-only
object(C3)#3 (0) {
}"##, 0);
}
