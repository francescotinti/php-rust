//! S-195, lot 78: surplus arguments to the methods of internal classes; reflection — subclasses and interfaces, invoke
//! and constructors, declared defaults of properties, the text of constants and parameters.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn surplus_arguments_to_an_internal_method_are_refused() {
    check(r##"function t($f) { try { $r = $f(); echo "ok\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
t(fn() => (new ArrayObject([]))->count(1));
t(fn() => (new ArrayIterator([]))->current(1, 2));
t(fn() => new ArrayObject([], 0, 'ArrayIterator', 4));
t(fn() => (new ReflectionClass('stdClass'))->getName(1));
t(fn() => (new ReflectionClass('stdClass'))->hasMethod('a', 'b'));
t(fn() => new ReflectionClass('stdClass', 1));
t(fn() => (new DateTime('2020-01-01'))->format('Y', 1));
t(fn() => (new DateTime('2020-01-01'))->setTime(1, 2, 3, 4));
t(fn() => (new DateTime('2020-01-01'))->setTime(1, 2, 3, 4, 5));
t(fn() => (new DateTime('2020-01-01'))->diff(new DateTime('2021-01-01'), true)->invert);
t(fn() => new Exception('a', 1, null, 4));
t(fn() => (new Exception('a'))->getMessage(1));
class MyE extends Exception {} t(fn() => new MyE('a', 1, null, 4));
class MyAO extends ArrayObject {} t(fn() => (new MyAO)->count(7));
class MyAO2 extends ArrayObject { function count(): int { return 3; } } t(fn() => (new MyAO2)->count(7));
t(fn() => (new SplStack)->push(1, 2));
t(fn() => (new SplObjectStorage)->count(1, 2));
t(fn() => (new SplFixedArray(2))->getSize(1));
t(fn() => iterator_to_array(new ArrayIterator([1]), true, 3));
t(fn() => (new SplDoublyLinkedList)->isEmpty(null));
t(fn() => (new ArrayIterator([3,1]))->uasort(fn($a, $b) => $a <=> $b, 9));
t(fn() => array_map([new ArrayIterator([1]), 'count'], [1, 2]));
t(fn() => call_user_func([new ArrayIterator([1]), 'count'], 1));
t(fn() => call_user_func_array([new ArrayObject([1]), 'count'], [1, 2]));
t(fn() => (new ReflectionMethod('ArrayObject', 'count'))->invoke(new ArrayObject, 1));
t(fn() => (function() { return func_num_args(); })(1, 2, 3));
t(fn() => (new DateTimeImmutable('2020-01-01'))->getTimestamp(5));
t(fn() => DateTime::createFromFormat('Y', '2020', null, 4));"##, r##"ArgumentCountError: ArrayObject::count() expects exactly 0 arguments, 1 given
ArgumentCountError: ArrayIterator::current() expects exactly 0 arguments, 2 given
ArgumentCountError: ArrayObject::__construct() expects at most 3 arguments, 4 given
ArgumentCountError: ReflectionClass::getName() expects exactly 0 arguments, 1 given
ArgumentCountError: ReflectionClass::hasMethod() expects exactly 1 argument, 2 given
ArgumentCountError: ReflectionClass::__construct() expects exactly 1 argument, 2 given
ArgumentCountError: DateTime::format() expects exactly 1 argument, 2 given
ok
ArgumentCountError: DateTime::setTime() expects at most 4 arguments, 5 given
ok
ArgumentCountError: Exception::__construct() expects at most 3 arguments, 4 given
ArgumentCountError: Exception::getMessage() expects exactly 0 arguments, 1 given
ArgumentCountError: Exception::__construct() expects at most 3 arguments, 4 given
ArgumentCountError: ArrayObject::count() expects exactly 0 arguments, 1 given
ok
ArgumentCountError: SplDoublyLinkedList::push() expects exactly 1 argument, 2 given
ArgumentCountError: SplObjectStorage::count() expects at most 1 argument, 2 given
ArgumentCountError: SplFixedArray::getSize() expects exactly 0 arguments, 1 given
ArgumentCountError: iterator_to_array() expects at most 2 arguments, 3 given
ArgumentCountError: SplDoublyLinkedList::isEmpty() expects exactly 0 arguments, 1 given
ArgumentCountError: ArrayIterator::uasort() expects exactly 1 argument, 2 given
ArgumentCountError: ArrayIterator::count() expects exactly 0 arguments, 1 given
ArgumentCountError: ArrayIterator::count() expects exactly 0 arguments, 1 given
ArgumentCountError: ArrayObject::count() expects exactly 0 arguments, 2 given
ArgumentCountError: ArrayObject::count() expects exactly 0 arguments, 1 given
ok
ArgumentCountError: DateTimeImmutable::getTimestamp() expects exactly 0 arguments, 1 given
ArgumentCountError: DateTime::createFromFormat() expects at most 3 arguments, 4 given"##, 0);
}

#[test]
fn reflection_tells_subclasses_and_interfaces_as_the_engine() {
    check(r##"function t($f) { try { var_dump($f()); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
interface I {} interface J extends I {} class A implements J {} class B extends A {} trait T {} enum En: int implements I { case X = 1; }
abstract class Ab { abstract function foo(); static function st() { return 's'; } function two($a, $b) {} private function pv() { return 'pv'; } }
class Co extends Ab { function foo() { return 'foo'; } }
$rb = new ReflectionClass('B');
t(fn() => $rb->implementsInterface('I')); t(fn() => $rb->implementsInterface('i')); t(fn() => $rb->implementsInterface('\\I')); t(fn() => $rb->implementsInterface(new ReflectionClass('J')));
t(fn() => $rb->implementsInterface('A')); t(fn() => $rb->implementsInterface('a')); t(fn() => $rb->implementsInterface('Nope')); t(fn() => $rb->implementsInterface('T')); t(fn() => $rb->implementsInterface('En'));
t(fn() => (new ReflectionClass('I'))->implementsInterface('I')); t(fn() => (new ReflectionClass('En'))->implementsInterface('UnitEnum')); t(fn() => $rb->implementsInterface(new ReflectionClass('A')));
t(fn() => $rb->isSubclassOf('A')); t(fn() => $rb->isSubclassOf('a')); t(fn() => $rb->isSubclassOf('B')); t(fn() => $rb->isSubclassOf('b')); t(fn() => $rb->isSubclassOf('I')); t(fn() => $rb->isSubclassOf('\\A'));
t(fn() => $rb->isSubclassOf(new ReflectionClass('A'))); t(fn() => $rb->isSubclassOf('Nope')); t(fn() => $rb->isSubclassOf('T')); t(fn() => $rb->isSubclassOf(new ReflectionObject(new A))); t(fn() => $rb->isSubclassOf('\\Nope'));
t(fn() => (new ReflectionObject(new B))->isSubclassOf('A')); t(fn() => (new ReflectionClass('J'))->isSubclassOf('I')); t(fn() => (new ReflectionClass('I'))->isSubclassOf('I'));"##, r##"bool(true)
bool(true)
bool(true)
bool(true)
ReflectionException: A is not an interface
ReflectionException: A is not an interface
ReflectionException: Interface "Nope" does not exist
ReflectionException: T is not an interface
ReflectionException: En is not an interface
bool(true)
bool(true)
ReflectionException: A is not an interface
bool(true)
bool(true)
bool(false)
bool(false)
bool(true)
bool(true)
bool(true)
ReflectionException: Class "Nope" does not exist
bool(false)
bool(true)
ReflectionException: Class "\Nope" does not exist
bool(true)
bool(true)
bool(false)"##, 0);
}

#[test]
fn reflection_invokes_and_constructs_as_the_engine() {
    check(r##"function t($f) { try { var_dump($f()); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
interface I {} interface J extends I {} class A implements J {} class B extends A {} trait T {} enum En: int implements I { case X = 1; }
abstract class Ab { abstract function foo(); static function st() { return 's'; } function two($a, $b) {} private function pv() { return 'pv'; } }
class Co extends Ab { function foo() { return 'foo'; } }
$m = new ReflectionMethod('Ab', 'foo'); $s = new ReflectionMethod('Ab', 'st'); $f = new ReflectionMethod('Co', 'foo'); $two = new ReflectionMethod('Ab', 'two'); $pv = new ReflectionMethod('Ab', 'pv');
t(fn() => $m->invoke(new Co)); t(fn() => $m->invokeArgs(new Co, [])); t(fn() => $m->invoke(null)); t(fn() => $s->invoke(null)); t(fn() => $s->invoke(new Co)); t(fn() => $s->invokeArgs());
t(fn() => $f->invoke(true)); t(fn() => $f->invoke('Co')); t(fn() => $f->invoke()); t(fn() => $f->invoke(null)); t(fn() => $f->invoke(new stdClass)); t(fn() => $f->invoke(new Co)); t(fn() => $f->invoke(new Co, 1, 2));
t(fn() => $f->invokeArgs(new Co, true)); t(fn() => $f->invokeArgs(new Co)); t(fn() => $f->invokeArgs(new Co, [1], 3)); t(fn() => $two->invoke(new Co)); t(fn() => $two->invokeArgs(new Co, [1])); t(fn() => $pv->invoke(new Co));
t(fn() => (new ReflectionClass('Co'))->newInstance(1)); class N2 { function __construct($a, $b) {} } t(fn() => (new ReflectionClass('N2'))->newInstance(1)); t(fn() => (new ReflectionClass('N2'))->newInstanceArgs([]));
t(fn() => (new ReflectionFunction(function ($a, $b) {}))->invoke(1)); t(fn() => (new ArrayIterator([2, 1]))->uasort(function ($a, $b, $c) { return 0; }));
class P { public $pub; private $priv; static $st; }
t(fn() => (new ReflectionProperty('Nope', 'x'))->name); t(fn() => (new ReflectionProperty(5, 'x'))->name); t(fn() => (new ReflectionProperty('P', 'nope'))->name); t(fn() => (new ReflectionProperty('P', 'priv'))->name); t(fn() => (new ReflectionProperty(new P, 'pub'))->class); t(fn() => (new ReflectionProperty('p', 'pub'))->class); t(fn() => (new ReflectionProperty([], 'pub'))->class); t(fn() => (new ReflectionProperty('T', 'x'))->class);
function fn1($a, $b = 2) {}
t(fn() => (new ReflectionParameter('fn1', 0))->name); t(fn() => (new ReflectionParameter('fn1', 'b'))->name); t(fn() => (new ReflectionParameter('fn1', 5))->name); t(fn() => (new ReflectionParameter('fn1', 'zz'))->name); t(fn() => (new ReflectionParameter('fn1', -1))->name);
t(fn() => (new ReflectionParameter('nofn', 0))->name); t(fn() => (new ReflectionParameter(['Nope', 'm'], 0))->name); t(fn() => (new ReflectionParameter(['Ab', 'nom'], 0))->name); t(fn() => (new ReflectionParameter(['ab', 'two'], 1))->name); t(fn() => (new ReflectionParameter([new Co, 'two'], 'a'))->name);
t(fn() => (new ReflectionParameter(1, 0))->name); t(fn() => (new ReflectionParameter('fn1'))->name); t(fn() => (new ReflectionParameter(function ($q) {}, 0))->name); t(fn() => (new ReflectionParameter(new stdClass, 0))->name); t(fn() => (new ReflectionParameter(['Ab'], 0))->name); t(fn() => (new ReflectionParameter('Ab::two', 0))->name); t(fn() => (new ReflectionParameter('fn1', '1'))->name);
t(fn() => new ReflectionMethod('Nope', 'foo')); t(fn() => new ReflectionMethod('Co', 'nope')); t(fn() => (new ReflectionMethod('co', 'FOO'))->name);"##, r##"ReflectionException: Trying to invoke abstract method Ab::foo()
ReflectionException: Trying to invoke abstract method Ab::foo()
ReflectionException: Trying to invoke abstract method Ab::foo()
string(1) "s"
string(1) "s"
ArgumentCountError: ReflectionMethod::invokeArgs() expects exactly 2 arguments, 0 given
TypeError: ReflectionMethod::invoke(): Argument #1 ($object) must be of type ?object, true given
TypeError: ReflectionMethod::invoke(): Argument #1 ($object) must be of type ?object, string given
ArgumentCountError: ReflectionMethod::invoke() expects at least 1 argument, 0 given
ReflectionException: Trying to invoke non static method Co::foo() without an object
ReflectionException: Given object is not an instance of the class this method was declared in
string(3) "foo"
string(3) "foo"
TypeError: ReflectionMethod::invokeArgs(): Argument #2 ($args) must be of type array, true given
ArgumentCountError: ReflectionMethod::invokeArgs() expects exactly 2 arguments, 1 given
ArgumentCountError: ReflectionMethod::invokeArgs() expects exactly 2 arguments, 3 given
ArgumentCountError: Too few arguments to function Ab::two(), 0 passed and exactly 2 expected
ArgumentCountError: Too few arguments to function Ab::two(), 1 passed and exactly 2 expected
string(2) "pv"
ReflectionException: Class Co does not have a constructor, so you cannot pass any constructor arguments
ArgumentCountError: Too few arguments to function N2::__construct(), 1 passed and exactly 2 expected
ArgumentCountError: Too few arguments to function N2::__construct(), 0 passed and exactly 2 expected
ArgumentCountError: Too few arguments to function {closure:{closure:Command line code:10}:10}(), 1 passed and exactly 2 expected
ArgumentCountError: Too few arguments to function {closure:{closure:Command line code:10}:10}(), 2 passed and exactly 3 expected
ReflectionException: Class "Nope" does not exist
ReflectionException: Class "5" does not exist
ReflectionException: Property P::$nope does not exist
string(4) "priv"
string(1) "P"
string(1) "P"
TypeError: ReflectionProperty::__construct(): Argument #1 ($class) must be of type object|string, array given
ReflectionException: Property T::$x does not exist
string(1) "a"
string(1) "b"
ReflectionException: The parameter specified by its offset could not be found
ReflectionException: The parameter specified by its name could not be found
ValueError: ReflectionParameter::__construct(): Argument #2 ($param) must be greater than or equal to 0
ReflectionException: Function nofn() does not exist
ReflectionException: Class "Nope" does not exist
ReflectionException: Method Ab::nom() does not exist
string(1) "b"
string(1) "a"
ReflectionException: ReflectionParameter::__construct(): Argument #1 ($function) must be a string, an array(class, method), or a callable object, int given
ArgumentCountError: ReflectionParameter::__construct() expects exactly 2 arguments, 1 given
string(1) "q"
ReflectionException: Method stdClass::__invoke() does not exist
ReflectionException: Expected array($object, $method) or array($classname, $method)
ReflectionException: Function Ab::two() does not exist
ReflectionException: The parameter specified by its name could not be found
ReflectionException: Class "Nope" does not exist
ReflectionException: Method Co::nope() does not exist
string(3) "foo""##, 0);
}

#[test]
fn reflection_gives_the_declared_default_of_a_property() {
    check(r##"define('FOO', 42); enum Foo { case Bar; }
class A { private $p1 = 1; protected $p2 = 'x'; public $p3 = [1, 2]; public $n; public int $t; public int $t2 = 5; static $s1; static $s2 = 12; static int $s3; public $ast = 2 * 2; public Foo $e = Foo::Bar; public $ea = [Foo::Bar]; public ?int $nn = null; private static $ps = 'ps'; public $f = 1.5; public $b = true; public $str = "a'b"; const K = 3; public $k = self::K; static $sk = self::K . 'x'; public readonly int $ro; }
class B extends A { public $p3 = [3]; private $own = 'o'; }
foreach (['A', 'B'] as $c) foreach ((new ReflectionClass($c))->getProperties() as $p) { echo $p; var_dump($p->hasDefaultValue()); var_dump(@$p->getDefaultValue()); }
echo new ReflectionProperty('A', 'p1'); var_dump((new ReflectionProperty('A', 'p1'))->getDefaultValue());
$o = new A; $o->dyn = 1; $p = new ReflectionProperty($o, 'dyn'); echo $p; var_dump($p->hasDefaultValue(), $p->getDefaultValue(), $p->isDynamic(), $p->isDefault());
print_r((new ReflectionClass('B'))->getDefaultProperties()); print_r((new ReflectionClass('A'))->getStaticProperties());"##, r##"Property [ private $p1 = 1 ]
bool(true)
int(1)
Property [ protected $p2 = 'x' ]
bool(true)
string(1) "x"
Property [ public $p3 = [1, 2] ]
bool(true)
array(2) {
  [0]=>
  int(1)
  [1]=>
  int(2)
}
Property [ public $n = NULL ]
bool(true)
NULL
Property [ public int $t ]
bool(false)
NULL
Property [ public int $t2 = 5 ]
bool(true)
int(5)
Property [ public static $s1 = NULL ]
bool(true)
NULL
Property [ public static $s2 = 12 ]
bool(true)
int(12)
Property [ public static int $s3 ]
bool(false)
NULL
Property [ public $ast = 4 ]
bool(true)
int(4)
Property [ public Foo $e = Foo::Bar ]
bool(true)
enum(Foo::Bar)
Property [ public $ea = [Foo::Bar] ]
bool(true)
array(1) {
  [0]=>
  enum(Foo::Bar)
}
Property [ public ?int $nn = NULL ]
bool(true)
NULL
Property [ private static $ps = 'ps' ]
bool(true)
string(2) "ps"
Property [ public $f = 1.5 ]
bool(true)
float(1.5)
Property [ public $b = true ]
bool(true)
bool(true)
Property [ public $str = 'a'b' ]
bool(true)
string(3) "a'b"
Property [ public $k = 3 ]
bool(true)
int(3)
Property [ public static $sk = '3x' ]
bool(true)
string(2) "3x"
Property [ public protected(set) readonly int $ro ]
bool(false)
NULL
Property [ public $p3 = [3] ]
bool(true)
array(1) {
  [0]=>
  int(3)
}
Property [ private $own = 'o' ]
bool(true)
string(1) "o"
Property [ protected $p2 = 'x' ]
bool(true)
string(1) "x"
Property [ public $n = NULL ]
bool(true)
NULL
Property [ public int $t ]
bool(false)
NULL
Property [ public int $t2 = 5 ]
bool(true)
int(5)
Property [ public static $s1 = NULL ]
bool(true)
NULL
Property [ public static $s2 = 12 ]
bool(true)
int(12)
Property [ public static int $s3 ]
bool(false)
NULL
Property [ public $ast = 4 ]
bool(true)
int(4)
Property [ public Foo $e = Foo::Bar ]
bool(true)
enum(Foo::Bar)
Property [ public $ea = [Foo::Bar] ]
bool(true)
array(1) {
  [0]=>
  enum(Foo::Bar)
}
Property [ public ?int $nn = NULL ]
bool(true)
NULL
Property [ public $f = 1.5 ]
bool(true)
float(1.5)
Property [ public $b = true ]
bool(true)
bool(true)
Property [ public $str = 'a'b' ]
bool(true)
string(3) "a'b"
Property [ public $k = 3 ]
bool(true)
int(3)
Property [ public static $sk = '3x' ]
bool(true)
string(2) "3x"
Property [ public protected(set) readonly int $ro ]
bool(false)
NULL
Property [ private $p1 = 1 ]
int(1)

Deprecated: Creation of dynamic property A::$dyn is deprecated in Command line code on line 6
Property [ <dynamic> public $dyn ]

Deprecated: ReflectionProperty::getDefaultValue() for a property without a default value is deprecated, use ReflectionProperty::hasDefaultValue() to check if the default value exists in Command line code on line 6
bool(false)
NULL
bool(true)
bool(false)
Array
(
    [s1] => 
    [s2] => 12
    [sk] => 3x
    [p3] => Array
        (
            [0] => 3
        )

    [own] => o
    [p2] => x
    [n] => 
    [t2] => 5
    [ast] => 4
    [e] => Foo Enum
        (
            [name] => Bar
        )

    [ea] => Array
        (
            [0] => Foo Enum
                (
                    [name] => Bar
                )

        )

    [nn] => 
    [f] => 1.5
    [b] => 1
    [str] => a'b
    [k] => 3
)
Array
(
    [s1] => 
    [s2] => 12
    [ps] => ps
    [sk] => 3x
)"##, 0);
}

#[test]
fn reflection_prints_constants_parameters_and_names_as_the_engine() {
    check(r##"class K { const T = true; const F = false; const N = null; const A = [1]; const S = 's'; const FL = 1.0; public function Foo() {} private function priv() {} private $pp; protected $pr; private static $ps; }
class L extends K {} interface I1 {} abstract class Ab1 implements IteratorAggregate {} class It implements IteratorAggregate { function getIterator(): Iterator { return new ArrayIterator([]); } } trait Tr {}
echo new ReflectionClassConstant('K', 'T'), new ReflectionClassConstant('K', 'F'), new ReflectionClassConstant('K', 'N'), new ReflectionClassConstant('K', 'A'), new ReflectionClassConstant('K', 'FL');
echo (new ReflectionMethod('K', 'foo'))->name, (new ReflectionMethod('L', 'FOO'))->getName(), (new ReflectionClass('L'))->getMethod('fOO')->name, "\n";
foreach (['I1', 'Ab1', 'It', 'Tr', 'ArrayObject', 'Traversable', 'Iterator', 'Generator', 'stdClass', 'ArrayIterator'] as $c) { echo $c, ' '; var_dump((new ReflectionClass($c))->isIterable()); }
function pf($a = [1, 'k' => 'v'], $b = 'it\'s', $c = [[], [1]], $d = 1.0, $e = null, $g = 'a long string beyond fifteen') {} echo new ReflectionFunction('pf');
$ary = [1]; try { ReflectionReference::fromArrayElement($ary, 3); } catch (Throwable $e) { echo get_class($e), $e->getMessage(), "\n"; } try { ReflectionReference::fromArrayElement($ary, 'x'); } catch (Throwable $e) { echo get_class($e), $e->getMessage(), "\n"; }"##, r##"Constant [ public bool T ] { 1 }
Constant [ public bool F ] {  }
Constant [ public null N ] {  }
Constant [ public array A ] { Array }
Constant [ public float FL ] { 1 }
FooFooFoo
I1 bool(false)
Ab1 bool(false)
It bool(true)
Tr bool(false)
ArrayObject bool(true)
Traversable bool(false)
Iterator bool(false)
Generator bool(true)
stdClass bool(false)
ArrayIterator bool(true)
Function [ <user> function pf ] {
  @@ Command line code 6 - 6

  - Parameters [6] {
    Parameter #0 [ <optional> $a = [0 => 1, 'k' => 'v'] ]
    Parameter #1 [ <optional> $b = 'it's' ]
    Parameter #2 [ <optional> $c = [[], [1]] ]
    Parameter #3 [ <optional> $d = 1.0 ]
    Parameter #4 [ <optional> $e = NULL ]
    Parameter #5 [ <optional> $g = 'a long string beyond fifteen' ]
  }
}
ReflectionExceptionArray key not found
ReflectionExceptionArray key not found"##, 0);
}
