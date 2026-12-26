//! S-195, lot 52: attributes and Reflection residues — start lines, hooks as methods, trait attributes, __PROPERTY__, export text, delayed validators.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn start_line_skips_attributes() {
    check(r##"#[A]
#[B]
final
class X {
    #[A]
    public
    static
    function f() {}
    #[A]
    protected
    function g() {}
    #[A] public $p;
    #[A]
    const K = 1;
}
#[A]
function
fn1() {}
#[A]
interface I {}
#[A]
trait T {}
#[A]
enum E {}
$c = #[A]
  function() {};
$a = #[A]
  static fn() => 1;
$o = new #[A]
  class {};
foreach (['X','I','T','E'] as $n) { $r = new ReflectionClass($n); echo $n, ' ', $r->getStartLine(), '-', $r->getEndLine(), "\n"; }
echo 'f ', (new ReflectionMethod('X','f'))->getStartLine(), ' g ', (new ReflectionMethod('X','g'))->getStartLine(), ' fn1 ', (new ReflectionFunction('fn1'))->getStartLine(), ' c ', (new ReflectionFunction($c))->getStartLine(), ' a ', (new ReflectionFunction($a))->getStartLine(), ' anon ', (new ReflectionClass($o))->getStartLine(), "\n";"##, r##"X 4-15
I 20-20
T 22-22
E 24-24
f 8 g 11 fn1 17 c 26 a 28 anon 30"##, 0);
}

#[test]
fn error_lines_of_attributed_declarations() {
    check(r##"#[A]
#[B]
function f($a) {}
try { f(); } catch (ArgumentCountError $e) { echo $e->getMessage(), "\n"; }
$c = #[A]
  #[B]
  function() { return __FUNCTION__; };
echo $c(), "\n";
#[A]
#[B]
class X {}
echo (new ReflectionClass('X'))->getStartLine(), "\n";
if (true) { class X {} }"##, r##"Too few arguments to function f(), 0 passed in Command line code on line 4 and exactly 1 expected
{closure:Command line code:7}
11

Fatal error: Cannot redeclare class X (previously declared in Command line code:11) in Command line code on line 13
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn hook_as_reflection_method() {
    check(r##"#[Attribute] class A { function __construct(public $x = 0) {} }
class C {
    public int $prop {
        #[A(1)] get { return 5; }
        #[A(2)]
        final set(int $v) { echo "set $v\n"; }
    }
    public $plain = 1;
    public $virt { get => 7; }
}
class D extends C {}
$rp = new ReflectionProperty(D::class, 'prop');
$g = $rp->getHook(PropertyHookType::Get); $s = $rp->getHook(PropertyHookType::Set);
var_dump(get_class($g), $g->name, $g->class, $g->getName(), $g->getShortName(), $g->getDeclaringClass()->name);
var_dump($g->getAttributes()[0]->getName(), $g->getAttributes()[0]->getArguments(), $s->getAttributes()[0]->newInstance()->x);
var_dump($g->isPublic(), $s->isFinal(), $g->isStatic(), $g->isAbstract(), $g->getNumberOfParameters(), $s->getNumberOfParameters(), $s->getParameters()[0]->name, (string)$s->getParameters()[0]->getType());
var_dump($g->getStartLine(), $s->getStartLine(), $s->getEndLine(), true, $g->isUserDefined());
var_dump(array_keys($rp->getHooks()), count((new ReflectionProperty('C','plain'))->getHooks()), (new ReflectionProperty('C','plain'))->getHook(PropertyHookType::Get));
var_dump(array_keys((new ReflectionProperty('C','virt'))->getHooks()), (new ReflectionProperty('C','virt'))->getHook(PropertyHookType::Set));
$o = new D;
var_dump($g->invoke($o)); $s->invoke($o, 3);
echo $g, $s;
try { new ReflectionMethod('C', '$prop::get'); } catch (ReflectionException $e) { echo $e->getMessage(), "\n"; }
var_dump(method_exists('C', '$prop::get'), $g->getReturnType(), $g->getDocComment(), $g->returnsReference(), $g->getModifiers(), $s->getModifiers());
var_dump($g == $rp->getHook(PropertyHookType::Get), $g->hasPrototype(), $g->isConstructor());"##, r##"string(16) "ReflectionMethod"
string(10) "$prop::get"
string(1) "C"
string(10) "$prop::get"
string(10) "$prop::get"
string(1) "C"
string(1) "A"
array(1) {
  [0]=>
  int(1)
}
int(2)
bool(true)
bool(true)
bool(false)
bool(false)
int(0)
int(1)
string(1) "v"
string(3) "int"
int(4)
int(6)
int(6)
bool(true)
bool(true)
array(2) {
  [0]=>
  string(3) "get"
  [1]=>
  string(3) "set"
}
int(0)
NULL
array(1) {
  [0]=>
  string(3) "get"
}
NULL
int(5)
set 3
Method [ <user> public method $prop::get ] {
  @@ Command line code 4 - 4

  - Parameters [0] {
  }
  - Return [ int ]
}
Method [ <user> final public method $prop::set ] {
  @@ Command line code 6 - 6

  - Parameters [1] {
    Parameter #0 [ <required> int $v ]
  }
  - Return [ void ]
}
Method C::$prop::get() does not exist
bool(false)
object(ReflectionNamedType)#7 (0) {
}
bool(false)
bool(false)
int(1)
int(33)
bool(true)
bool(false)
bool(false)"##, 0);
}

#[test]
fn hook_attributes_and_property_const() {
    check(r##"class Foo {
    #[A(__PROPERTY__)]
    public string $i = __PROPERTY__ {
        #[A(__PROPERTY__)]
        get { $f = function() { return __PROPERTY__; }; $g = fn() => __PROPERTY__; var_dump(__PROPERTY__, $f(), $g(), __FUNCTION__, __METHOD__); return $this->i; }
        set (#[A(__PROPERTY__)] string $v) { $this->i = $v; }
    }
    #[A(__PROPERTY__)]
    public $plain = __PROPERTY__, $two = __PROPERTY__ . '!';
    public static $st = __PROPERTY__;
    const K = __PROPERTY__;
    function m($x = __PROPERTY__) { var_dump(__PROPERTY__, $x); }
    function __construct(#[A(__PROPERTY__)] public $promo = __PROPERTY__) {}
}
$f = new Foo; var_dump($f->i, $f->plain, $f->two, Foo::$st, Foo::K, $f->promo); $f->m(); var_dump(__PROPERTY__);
$r = new ReflectionClass('Foo');
var_dump($r->getProperty('i')->getAttributes()[0]->getArguments(), $r->getProperty('plain')->getAttributes()[0]->getArguments(), $r->getProperty('two')->getAttributes()[0]->getArguments(), $r->getProperty('promo')->getAttributes()[0]->getArguments());"##, r##"string(1) "i"
string(0) ""
string(0) ""
string(7) "$i::get"
string(12) "Foo::$i::get"
string(1) "i"
string(5) "plain"
string(4) "two!"
string(2) "st"
string(0) ""
string(0) ""
string(0) ""
string(0) ""
string(0) ""
array(1) {
  [0]=>
  string(1) "i"
}
array(1) {
  [0]=>
  string(5) "plain"
}
array(1) {
  [0]=>
  string(5) "plain"
}
array(1) {
  [0]=>
  string(0) ""
}"##, 0);
}

#[test]
fn hooked_property_export() {
    check(r##"abstract class C {
    public string $a { get => 'x'; set => $value; }
    public $b { get => 1; }
    public int $c = 3 { set { $this->c = $value; } }
    public $d { &get => $this->d; }
    abstract public $e { get; set; }
    public $f { final get => 1; }
    protected private(set) int $g { get => 1; set(int $v) {} }
    public $plain = 5;
    public static $s;
    public readonly int $ro;
    final public $fin { get => 2; }
}
interface I { public $ip { get; } }
class D extends C { public $e { get => 1; set {} } }
foreach (['C', 'I', 'D'] as $n) foreach ((new ReflectionClass($n))->getProperties() as $p) echo $p;
echo strtok((string)new ReflectionClass('C'), "\n"), "\n", strtok((string)new ReflectionClass('I'), "\n"), "\n", strtok((string)new ReflectionObject(new D), "\n"), "\n";"##, r##"Property [ public string $a { get; set; } ]
Property [ public virtual $b { get; } ]
Property [ public int $c = 3 { set; } ]
Property [ public $d = NULL { get; } ]
Property [ abstract public virtual $e { get; set; } ]
Property [ public virtual $f { final get; } ]
Property [ final protected private(set) virtual int $g { get; set; } ]
Property [ public $plain = 5 ]
Property [ public static $s = NULL ]
Property [ public protected(set) readonly int $ro ]
Property [ final public virtual $fin { get; } ]
Property [ abstract public virtual $ip { get; } ]
Property [ public virtual $e { get; set; } ]
Property [ public string $a { get; set; } ]
Property [ public virtual $b { get; } ]
Property [ public int $c = 3 { set; } ]
Property [ public $d = NULL { get; } ]
Property [ public virtual $f { final get; } ]
Property [ final protected private(set) virtual int $g { get; set; } ]
Property [ public $plain = 5 ]
Property [ public static $s = NULL ]
Property [ public protected(set) readonly int $ro ]
Property [ final public virtual $fin { get; } ]
Class [ <user> <iterateable> abstract class C ] {
Interface [ <user> <iterateable> interface I ] {
Object of class [ <user> <iterateable> class D extends C ] {"##, 0);
}

#[test]
fn enum_and_readonly_export() {
    check(r##"enum E { case A; const K = 1; function m() {} }
enum B: string implements Countable { case A = 'a'; function count(): int { return 1; } }
readonly class R {}
final readonly class FR {}
abstract readonly class AR {}
class H { public string $a { set { } } public string $b { set(string|int $v) { } } public $c { set { } } public ?int $d { set => $value; get => 1; } }
foreach (['E', 'B'] as $n) echo new ReflectionClass($n);
foreach (['R', 'FR', 'AR'] as $n) echo strtok((string)new ReflectionClass($n), "\n"), "\n";
echo strtok((string)new ReflectionObject(E::A), "\n"), "\n";
foreach (['a', 'b', 'c', 'd'] as $p) { $h = (new ReflectionProperty('H', $p))->getHook(PropertyHookType::Set); echo $h; $q = $h->getParameters()[0]; var_dump($q->name, (string)$q->getType(), $q->hasType()); }
echo (new ReflectionProperty('H', 'd'))->getHook(PropertyHookType::Get);"##, r##"Enum [ <user> enum E implements UnitEnum ] {
  @@ Command line code 1-1

  - Enum cases [1] {
    Case A
  }

  - Constants [1] {
    Constant [ public int K ] { 1 }
  }

  - Static properties [0] {
  }

  - Static methods [1] {
    Method [ <internal, prototype UnitEnum> static public method cases ] {

      - Parameters [0] {
      }
      - Return [ array ]
    }
  }

  - Properties [1] {
    Property [ public protected(set) readonly string $name ]
  }

  - Methods [1] {
    Method [ <user> public method m ] {
      @@ Command line code 1 - 1
    }
  }
}
Enum [ <user> enum B: string implements Countable, UnitEnum, BackedEnum ] {
  @@ Command line code 2-2

  - Enum cases [1] {
    Case A = a
  }

  - Constants [0] {
  }

  - Static properties [0] {
  }

  - Static methods [3] {
    Method [ <internal, prototype UnitEnum> static public method cases ] {

      - Parameters [0] {
      }
      - Return [ array ]
    }

    Method [ <internal, prototype BackedEnum> static public method from ] {

      - Parameters [1] {
        Parameter #0 [ <required> string|int $value ]
      }
      - Return [ static ]
    }

    Method [ <internal, prototype BackedEnum> static public method tryFrom ] {

      - Parameters [1] {
        Parameter #0 [ <required> string|int $value ]
      }
      - Return [ ?static ]
    }
  }

  - Properties [2] {
    Property [ public protected(set) readonly string $name ]
    Property [ public protected(set) readonly string $value ]
  }

  - Methods [1] {
    Method [ <user, prototype Countable> public method count ] {
      @@ Command line code 2 - 2

      - Parameters [0] {
      }
      - Return [ int ]
    }
  }
}
Class [ <user> readonly class R ] {
Class [ <user> final readonly class FR ] {
Class [ <user> abstract readonly class AR ] {
Object of class [ <user> enum E implements UnitEnum ] {
Method [ <user> public method $a::set ] {
  @@ Command line code 6 - 6

  - Parameters [1] {
    Parameter #0 [ <required> string $value ]
  }
  - Return [ void ]
}
string(5) "value"
string(6) "string"
bool(true)
Method [ <user> public method $b::set ] {
  @@ Command line code 6 - 6

  - Parameters [1] {
    Parameter #0 [ <required> string|int $v ]
  }
  - Return [ void ]
}
string(1) "v"
string(10) "string|int"
bool(true)
Method [ <user> public method $c::set ] {
  @@ Command line code 6 - 6

  - Parameters [1] {
    Parameter #0 [ <required> $value ]
  }
  - Return [ void ]
}
string(5) "value"
string(0) ""
bool(false)
Method [ <user> public method $d::set ] {
  @@ Command line code 6 - 6

  - Parameters [1] {
    Parameter #0 [ <required> ?int $value ]
  }
  - Return [ void ]
}
string(5) "value"
string(4) "?int"
bool(true)
Method [ <user> public method $d::get ] {
  @@ Command line code 6 - 6

  - Parameters [0] {
  }
  - Return [ ?int ]
}"##, 0);
}

#[test]
fn export_blank_line_between_methods() {
    check(r##"class C { static function a() {} static function b() {} function c() {} function d() {} private function e() {} }
echo new ReflectionClass('C');
interface J {} interface K extends J {}
echo strtok((string)new ReflectionClass('K'), "\n"), "\n";"##, r##"Class [ <user> class C ] {
  @@ Command line code 1-1

  - Constants [0] {
  }

  - Static properties [0] {
  }

  - Static methods [2] {
    Method [ <user> static public method a ] {
      @@ Command line code 1 - 1
    }

    Method [ <user> static public method b ] {
      @@ Command line code 1 - 1
    }
  }

  - Properties [0] {
  }

  - Methods [3] {
    Method [ <user> public method c ] {
      @@ Command line code 1 - 1
    }

    Method [ <user> public method d ] {
      @@ Command line code 1 - 1
    }

    Method [ <user> private method e ] {
      @@ Command line code 1 - 1
    }
  }
}
Interface [ <user> interface K extends J ] {"##, 0);
}

#[test]
fn enum_interfaces_declared_first() {
    check(r##"enum B: string implements Countable { case A = 'a'; function count(): int { return 1; } }
enum U implements JsonSerializable { case A; function jsonSerialize(): mixed { return 1; } }
var_dump(class_implements('B'), (new ReflectionClass('U'))->getInterfaceNames(), B::A instanceof BackedEnum, U::A instanceof UnitEnum, count(B::A), B::from('a') === B::A);"##, r##"array(3) {
  ["Countable"]=>
  string(9) "Countable"
  ["UnitEnum"]=>
  string(8) "UnitEnum"
  ["BackedEnum"]=>
  string(10) "BackedEnum"
}
array(2) {
  [0]=>
  string(16) "JsonSerializable"
  [1]=>
  string(8) "UnitEnum"
}
bool(true)
bool(true)
int(1)
bool(true)"##, 0);
}

#[test]
fn delayed_class_validators() {
    check(r##"#[DelayedTargetValidation] #[Attribute] trait T {}
#[DelayedTargetValidation] #[Attribute] interface I {}
#[DelayedTargetValidation] #[Attribute] abstract class A {}
#[DelayedTargetValidation] #[Attribute] enum E {}
#[DelayedTargetValidation] #[AllowDynamicProperties] readonly class R {}
#[DelayedTargetValidation] #[Deprecated] class D {}
#[DelayedTargetValidation] #[Deprecated] interface DI {}
#[Attribute] class Ok {}
foreach (['T','I','A','E','R','D','DI','Ok'] as $n) { $as = (new ReflectionClass($n))->getAttributes(); try { $as[count($as) - 1]->newInstance(); echo "$n ok\n"; } catch (Error $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }"##, r##"Error: Cannot apply #[\Attribute] to trait T
Error: Cannot apply #[\Attribute] to interface I
Error: Cannot apply #[\Attribute] to abstract class A
Error: Cannot apply #[\Attribute] to enum E
Error: Cannot apply #[\AllowDynamicProperties] to readonly class R
Error: Cannot apply #[\Deprecated] to class D
Error: Cannot apply #[\Deprecated] to interface DI
Ok ok"##, 0);
}

#[test]
fn delayed_nodiscard_on_hook() {
    check(r##"class C { public string $h { #[DelayedTargetValidation] #[NoDiscard] get => 'x'; #[DelayedTargetValidation] #[NoDiscard] set => $value; } #[NoDiscard] function m() { return 1; } }
foreach ([PropertyHookType::Get, PropertyHookType::Set] as $t) { $as = (new ReflectionProperty('C', 'h'))->getHook($t)->getAttributes(); try { $as[1]->newInstance(); echo "ok\n"; } catch (Error $e) { echo $e->getMessage(), "\n"; } }
var_dump(get_class((new ReflectionMethod('C', 'm'))->getAttributes()[0]->newInstance()));"##, r##"#[\NoDiscard] is not supported for property hooks
#[\NoDiscard] is not supported for property hooks
string(9) "NoDiscard""##, 0);
}

#[test]
fn trait_attributes() {
    check(r##"#[Attribute(Attribute::TARGET_ALL)] class A { function __construct(public $v = 0) {} }
#[A(1)] trait T { function m() {} } #[A(2)] interface I {} #[A(3)] enum E {} #[A(4)] abstract class C { use T; }
foreach (['T','I','E','C'] as $n) { $as = (new ReflectionClass($n))->getAttributes(); var_dump($n, count($as), $as ? $as[0]->newInstance()->v : null, $as ? $as[0]->getTarget() : null); }
var_dump(class_exists('T'), trait_exists('T'));"##, r##"string(1) "T"
int(1)
int(1)
int(1)
string(1) "I"
int(1)
int(2)
int(1)
string(1) "E"
int(1)
int(3)
int(1)
string(1) "C"
int(1)
int(4)
int(1)
bool(false)
bool(true)"##, 0);
}
