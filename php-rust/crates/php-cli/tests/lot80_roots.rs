//! S-195, lot 80: reflection — docblocks, start lines, a closed generator, the object a ReflectionProperty is
//! given, abstract methods, final statics, typed constants, defaults that are constants, property_exists().
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn a_docblock_is_slash_star_star_and_whitespace_and_the_first_item_consumes_it() {
    check(r##"/** d0 */
#[A]
function f1() {}
/*** nd */
function f2() {}
/**nd*/
function f3() {}
class K {
  /** p */ public $a = 2, $b, /** c */ $c = 1;
  /** s */ static protected $s, $t;
  /**?** nd */ public $q;
  /** k */ const A = 1, B = 2;
  /** m */ #[A] public static function m() {}
}
/** cl */
$c1 = function() {};
$c2 = /** ar */ fn() => 1;
$c3 = function() {};
foreach (['f1', 'f2', 'f3', $c1, $c2, $c3] as $f) { var_dump((new ReflectionFunction($f))->getDocComment()); }
foreach ((new ReflectionClass('K'))->getProperties() as $p) { echo $p->name, ' '; var_dump($p->getDocComment()); }
foreach ((new ReflectionClass('K'))->getReflectionConstants() as $k) { echo $k->name, ' '; var_dump($k->getDocComment()); }
var_dump((new ReflectionMethod('K', 'm'))->getDocComment());"##, r##"string(9) "/** d0 */"
bool(false)
bool(false)
string(9) "/** cl */"
string(9) "/** ar */"
bool(false)
a string(8) "/** p */"
b bool(false)
c string(8) "/** c */"
s string(8) "/** s */"
t bool(false)
q bool(false)
A string(8) "/** k */"
B bool(false)
string(8) "/** m */""##, 0);
}

#[test]
fn a_function_starts_at_its_own_line_not_at_its_first_statement() {
    check(r##"function f1() {
  static $a = 1;
  return 1; }
enum E: int { case A = 1;
  public function em(): int {
    return 1; }
}
class K {
  #[A]
  public
  static
  function m1() { return 1; }
}
$c2 =
  fn($x)
  => $x;
$a = #[A]
  static fn() => 1;
function gen() {

  yield 1;
}
foreach (['f1', 'gen', $c2, $a] as $f) { $r = new ReflectionFunction($f); echo $r->getStartLine(), '-', $r->getEndLine(), "\n"; }
foreach ([['E', 'em'], ['K', 'm1']] as [$c, $m]) { $r = new ReflectionMethod($c, $m); echo $r->getStartLine(), '-', $r->getEndLine(), "\n"; }
$g = gen(); $rg = new ReflectionGenerator($g); echo $rg->getExecutingLine(), "\n"; $g->current(); echo $rg->getExecutingLine(), "\n";"##, r##"1-3
19-22
15-16
18-18
5-6
12-12
19
21"##, 0);
}

#[test]
fn a_closed_generator_gives_no_information() {
    check(r##"function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
function gen() { yield 1; }
$g = gen(); $rg = new ReflectionGenerator($g);
t(fn() => $rg->isClosed());
foreach ($g as $_) {}
t(fn() => $rg->isClosed());
foreach (['getExecutingLine', 'getExecutingFile', 'getThis', 'getFunction', 'getExecutingGenerator', 'getTrace'] as $m) { t(fn() => $rg->$m()); }
t(fn() => new ReflectionGenerator($g));"##, r##"false
true
ReflectionException: Cannot fetch information from a closed Generator
ReflectionException: Cannot fetch information from a closed Generator
ReflectionException: Cannot fetch information from a closed Generator
ReflectionFunction
ReflectionException: Cannot fetch information from a closed Generator
ReflectionException: Cannot fetch information from a closed Generator
ReflectionGenerator"##, 0);
}

#[test]
fn reflection_property_checks_the_object_it_is_given() {
    check(r##"function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
class A { public $p = 1; private $q = 2; public int $t; public static $s = 5; }
class B extends A {}
class O { public $p = 9; }
enum E: int { case X = 0; }
$p = new ReflectionProperty('A', 'p'); $q = new ReflectionProperty('A', 'q'); $tt = new ReflectionProperty('A', 't'); $s = new ReflectionProperty('A', 's');
t(fn() => $p->getValue()); t(fn() => $p->getValue(null)); t(fn() => $p->getValue(new O)); t(fn() => $p->getValue(new B)); t(fn() => $p->getValue(new A));
t(fn() => $q->getValue(new B)); t(fn() => $q->getValue(new O)); t(fn() => $p->getValue(1)); t(fn() => $p->getValue('A'));
t(fn() => $s->getValue()); t(fn() => $s->getValue(new O)); t(fn() => $s->getValue(3));
t(fn() => $tt->isInitialized()); t(fn() => $tt->isInitialized(null)); t(fn() => $tt->isInitialized(new O)); t(fn() => $tt->isInitialized(new B)); t(fn() => $s->isInitialized()); t(fn() => $s->isInitialized(new O)); t(fn() => $tt->isInitialized(1));
t(fn() => $p->setValue(new O, 3)); t(fn() => $p->setValue(null, 3)); t(fn() => $p->setValue(new B, 3)); t(fn() => $p->setValue(1, 3)); t(fn() => $p->setValue(true, 3));
t(fn() => $p->getRawValue(new O)); t(fn() => $p->getRawValue(new B));
t(fn() => (new ReflectionProperty('E', 'value'))->setValue(E::X, 1)); t(fn() => (new ReflectionProperty('E', 'name'))->setValue(E::X, 'a')); t(fn() => (new ReflectionProperty('E', 'value'))->getValue(E::X));
echo E::X->value, "\n";"##, r##"TypeError: ReflectionProperty::getValue(): Argument #1 ($object) must be provided for instance properties
TypeError: ReflectionProperty::getValue(): Argument #1 ($object) must be provided for instance properties
ReflectionException: Given object is not an instance of the class this property was declared in
1
1
2
ReflectionException: Given object is not an instance of the class this property was declared in
TypeError: ReflectionProperty::getValue(): Argument #1 ($object) must be of type ?object, int given
TypeError: ReflectionProperty::getValue(): Argument #1 ($object) must be of type ?object, string given
5
5
TypeError: ReflectionProperty::getValue(): Argument #1 ($object) must be of type ?object, int given
TypeError: ReflectionProperty::isInitialized(): Argument #1 ($object) must be provided for instance properties
TypeError: ReflectionProperty::isInitialized(): Argument #1 ($object) must be provided for instance properties
ReflectionException: Given object is not an instance of the class this property was declared in
false
true
true
TypeError: ReflectionProperty::isInitialized(): Argument #1 ($object) must be of type ?object, int given
null
TypeError: ReflectionProperty::setValue(): Argument #1 ($objectOrValue) must be of type object, null given
null
TypeError: ReflectionProperty::setValue(): Argument #1 ($objectOrValue) must be of type object, int given
TypeError: ReflectionProperty::setValue(): Argument #1 ($objectOrValue) must be of type object, true given
ReflectionException: Given object is not an instance of the class this property was declared in
1
Error: Cannot modify readonly property E::$value
Error: Cannot modify readonly property E::$name
0
0"##, 0);
}

#[test]
fn an_abstract_method_is_refused_before_the_arguments_are_read() {
    check(r##"function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
class A { function m() { return 'm'; } static function sm() { return 'sm'; } }
class B extends A {} class O {}
abstract class Ab { abstract function foo(); }
$m = new ReflectionMethod('Ab', 'foo'); $sm = new ReflectionMethod('A', 'sm'); $im = new ReflectionMethod('A', 'm');
t(fn() => $m->invoke(true)); t(fn() => $m->invoke(null)); t(fn() => $m->invokeArgs(true, [])); t(fn() => $m->invoke());
t(fn() => $im->invoke(true)); t(fn() => $im->invoke(1.5)); t(fn() => $im->invoke('x')); t(fn() => $im->invoke([])); t(fn() => $im->invoke(null)); t(fn() => $im->invoke(new O)); t(fn() => $im->invoke(new B)); t(fn() => $im->invoke());
t(fn() => $sm->invoke(true)); t(fn() => $sm->invoke(null)); t(fn() => $sm->invoke(new O)); t(fn() => $im->invokeArgs(new A, 3)); t(fn() => $im->invokeArgs(1, [])); t(fn() => $im->invokeArgs(new A, [], 1)); t(fn() => $im->invokeArgs(new B, []));"##, r##"ReflectionException: Trying to invoke abstract method Ab::foo()
ReflectionException: Trying to invoke abstract method Ab::foo()
ReflectionException: Trying to invoke abstract method Ab::foo()
ReflectionException: Trying to invoke abstract method Ab::foo()
TypeError: ReflectionMethod::invoke(): Argument #1 ($object) must be of type ?object, true given
TypeError: ReflectionMethod::invoke(): Argument #1 ($object) must be of type ?object, float given
TypeError: ReflectionMethod::invoke(): Argument #1 ($object) must be of type ?object, string given
TypeError: ReflectionMethod::invoke(): Argument #1 ($object) must be of type ?object, array given
ReflectionException: Trying to invoke non static method A::m() without an object
ReflectionException: Given object is not an instance of the class this method was declared in
"m"
ArgumentCountError: ReflectionMethod::invoke() expects at least 1 argument, 0 given
TypeError: ReflectionMethod::invoke(): Argument #1 ($object) must be of type ?object, true given
"sm"
"sm"
TypeError: ReflectionMethod::invokeArgs(): Argument #2 ($args) must be of type array, int given
TypeError: ReflectionMethod::invokeArgs(): Argument #1 ($object) must be of type ?object, int given
ArgumentCountError: ReflectionMethod::invokeArgs() expects exactly 2 arguments, 3 given
"m""##, 0);
}

#[test]
fn final_statics_typed_constants_and_self_in_an_anonymous_class() {
    check(r##"class A { public $p = 1; public static $s = 5; public static final $sf = 1; public final $f = 1; function r(): self { return $this; } function st(): static { return $this; } }
foreach (['p', 's', 'sf', 'f'] as $n) { $r = new ReflectionProperty('A', $n); echo $n, ' ', $r->getModifiers(), ' ', json_encode($r->isFinal()), "\n"; }
$o = new class { function r(): self {} function p(self $x, ?self $y) {} };
echo (new ReflectionMethod('A', 'r'))->getReturnType()->getName(), ' ', (new ReflectionMethod('A', 'st'))->getReturnType()->getName(), "\n";
echo (new ReflectionMethod($o, 'r'))->getReturnType()->getName(), ' ', (new ReflectionMethod($o, 'p'))->getParameters()[0]->getType(), ' ', (new ReflectionMethod($o, 'p'))->getParameters()[1]->getType(), "\n";
interface I {}
class K { const ?int A = 1; const int|string B = 'x'; const C = 2; final public const array D = []; const I|null F = null; const mixed G = 1; const bool J = true; const ?K M = null; }
foreach ((new ReflectionClass('K'))->getReflectionConstants() as $c) { echo $c->name, ' ', json_encode($c->hasType()), ' ', $c->getType() === null ? 'null' : get_class($c->getType()) . ' ' . $c->getType() . ' ' . json_encode($c->getType()->allowsNull()), ' | ', $c; }"##, r##"p 1 false
s 17 false
sf 49 true
f 33 true
A static
self self ?self
A true ReflectionNamedType ?int true | Constant [ public ?int A ] { 1 }
B true ReflectionUnionType string|int false | Constant [ public string|int B ] { x }
C false null | Constant [ public int C ] { 2 }
D true ReflectionNamedType array false | Constant [ final public array D ] { Array }
F true ReflectionNamedType ?I true | Constant [ public ?I F ] {  }
G true ReflectionNamedType mixed true | Constant [ public mixed G ] { 1 }
J true ReflectionNamedType bool false | Constant [ public bool J ] { 1 }
M true ReflectionNamedType ?K true | Constant [ public ?K M ] {  }"##, 0);
}

#[test]
fn a_default_that_is_a_constant_shows_its_name_and_strings_are_escaped() {
    check(r##"namespace N { const NK = 5; class C { const BAR = 1;
  function m($a = K, $b = self::BAR, $c = \K, $d = NK, $e = C::BAR, $g = \N\NK, $i = self::class, $m = null, $n = 'x', $o = -1, $p = 1 + 2, $q = E::A, $s = true, $v = foobar, $w = namespace\NK, $y = [1, 2]) {} }
 enum E { case A; } }
namespace { const K = 'k'; class G { const X = 1; }
function f($a = 'a\\b', $b = "it's", $c = "l1\nl2\t", $d = 'exactly 15 chars', $f = "\0x\x7f\xff\e", $g = ['k\\' => 'a\\b', 2 => "q'"], $h = 1.0, $j = false, $k = [], $l = G::X) {}
foreach ((new ReflectionMethod('N\\C', 'm'))->getParameters() as $p) { echo $p, ' | ', json_encode($p->isDefaultValueConstant()), ' ', json_encode($p->isDefaultValueConstant() ? $p->getDefaultValueConstantName() : null), "\n"; }
foreach ((new ReflectionFunction('f'))->getParameters() as $p) { echo $p, "\n"; }
class P { public $a = 'a\\b', $b = "l1\nl2"; }
foreach ((new ReflectionClass('P'))->getProperties() as $p) { echo $p; } }"##, r##"Parameter #0 [ <optional> $a = N\K ] | true "N\\K"
Parameter #1 [ <optional> $b = self::BAR ] | true "self::BAR"
Parameter #2 [ <optional> $c = K ] | true "K"
Parameter #3 [ <optional> $d = N\NK ] | true "N\\NK"
Parameter #4 [ <optional> $e = \N\C::BAR ] | true "N\\C::BAR"
Parameter #5 [ <optional> $g = N\NK ] | true "N\\NK"
Parameter #6 [ <optional> $i = 'N\\C' ] | false null
Parameter #7 [ <optional> $m = NULL ] | false null
Parameter #8 [ <optional> $n = 'x' ] | false null
Parameter #9 [ <optional> $o = -1 ] | false null
Parameter #10 [ <optional> $p = 3 ] | false null
Parameter #11 [ <optional> $q = \N\E::A ] | true "N\\E::A"
Parameter #12 [ <optional> $s = true ] | false null
Parameter #13 [ <optional> $v = N\foobar ] | true "N\\foobar"
Parameter #14 [ <optional> $w = N\NK ] | true "N\\NK"
Parameter #15 [ <optional> $y = [1, 2] ] | false null
Parameter #0 [ <optional> $a = 'a\\b' ]
Parameter #1 [ <optional> $b = 'it's' ]
Parameter #2 [ <optional> $c = 'l1\nl2\t' ]
Parameter #3 [ <optional> $d = 'exactly 15 chars' ]
Parameter #4 [ <optional> $f = '\x00x\x7F\xFF\e' ]
Parameter #5 [ <optional> $g = ['k\\' => 'a\\b', 2 => 'q''] ]
Parameter #6 [ <optional> $h = 1.0 ]
Parameter #7 [ <optional> $j = false ]
Parameter #8 [ <optional> $k = [] ]
Parameter #9 [ <optional> $l = G::X ]
Property [ public $a = 'a\\b' ]
Property [ public $b = 'l1\nl2' ]"##, 0);
}

#[test]
fn property_exists_does_not_see_a_private_of_the_parent() {
    check(r##"class A { private $pa = 1; protected $pr = 2; public $pu = 3; private static $sa = 4; public static $su;
  function t($o) { return [property_exists($o, 'pa'), property_exists('B', 'pa'), property_exists($o, 'sa'), property_exists(static::class, 'sa')]; }
  static function s($o) { return [property_exists($o, 'pa'), property_exists('C', 'pb')]; } }
class B extends A { private $pb = 5; function u($o) { return [property_exists($o, 'pa'), property_exists($o, 'pb'), property_exists('A', 'pa'), property_exists('C', 'pb')]; } }
#[AllowDynamicProperties] class C extends B { public $decl; }
trait T { private $tp; } class U { use T; } class V extends U {}
$b = new B; $c = new C; $c->dyn = 1; $a = new A;
function j($v) { echo json_encode($v), "\n"; }
j([property_exists('A', 'pa'), property_exists('B', 'pa'), property_exists('C', 'pa'), property_exists('C', 'pb'), property_exists('B', 'pb'), property_exists('B', 'pr'), property_exists('B', 'pu'), property_exists('B', 'sa'), property_exists('A', 'sa'), property_exists('B', 'su')]);
j([property_exists($a, 'pa'), property_exists($b, 'pa'), property_exists($c, 'pa'), property_exists($c, 'pb'), property_exists($b, 'pb'), property_exists($c, 'dyn'), property_exists($c, 'nope'), property_exists('C', 'dyn'), property_exists($b, 'sa')]);
j($a->t($b)); j($b->t($c)); j(A::s($c)); j($b->u($c)); j($c->u($c));
j([property_exists('U', 'tp'), property_exists('V', 'tp'), property_exists(new V, 'tp'), property_exists('T', 'tp')]);
j([(new ReflectionClass('B'))->hasProperty('pa'), (new ReflectionClass('B'))->hasProperty('pb'), (new ReflectionClass('C'))->hasProperty('pb'), (new ReflectionObject($c))->hasProperty('dyn')]);
unset($c->decl); j([property_exists($c, 'decl'), property_exists('nope', 'x'), property_exists($b, '')]);"##, r##"[true,false,false,false,true,true,true,false,true,true]
[true,false,false,false,true,true,false,false,false]
[true,false,false,true]
[true,false,false,false]
[true,false]
[false,true,true,false]
[false,true,true,false]
[true,false,false,true]
[false,true,false,true]
[true,false,false]"##, 0);
}
