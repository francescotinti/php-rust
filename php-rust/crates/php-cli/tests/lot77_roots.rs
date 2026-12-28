//! S-195, lot 77: reflection — extension lookups, the engine's wording for missing arguments, argument types, enum and
//! case refusals, attribute text, uncloneable and unserializable handles, instantiability, deprecations.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn reflection_names_the_extension_of_classes_functions_and_constants() {
    check(r##"function t($f) { try { $r = $f(); echo is_scalar($r) || $r === null ? var_export($r, true) : gettype($r), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

t(fn() => (new ReflectionFunction('sleep'))->getExtensionName());
t(fn() => (new ReflectionFunction('sort'))->getExtension()->getName());
function mine() {} t(fn() => (new ReflectionFunction('mine'))->getExtension());
t(fn() => (new ReflectionFunction('mine'))->getExtensionName());
class Mine {} t(fn() => (new ReflectionClass('Mine'))->getExtensionName()); t(fn() => (new ReflectionClass('Mine'))->getExtension());
t(fn() => (new ReflectionClass('ArrayObject'))->getExtensionName());
t(fn() => (new ReflectionClass('ReflectionClass'))->getExtension()->getName());
t(fn() => (new ReflectionConstant('PHP_VERSION'))->getExtensionName());
t(fn() => (new ReflectionConstant('JSON_ERROR_NONE'))->getExtension()->getName());
const CT = 5; t(fn() => (new ReflectionConstant('CT'))->getExtensionName()); t(fn() => (new ReflectionConstant('CT'))->getExtension());
t(fn() => (new ReflectionConstant('\\CT'))->getNamespaceName()); t(fn() => (new ReflectionConstant('\\CT'))->getShortName());
t(fn() => (new ReflectionExtension('ctype'))->getClassNames() === []);
t(fn() => (new ReflectionExtension('standard'))->getFunctions()['sleep']->getName());
t(fn() => (new ReflectionExtension('reflection'))->getClasses()['ReflectionException']->getName());
t(fn() => get_class((new ReflectionExtension('reflection'))->getClasses()['PropertyHookType']));
t(fn() => in_array('ReflectionNamedType', (new ReflectionExtension('Reflection'))->getClassNames(), true));
t(fn() => implode(',', array_keys((new ReflectionExtension('pdo_sqlite'))->getDependencies())) . '=' . implode(',', (new ReflectionExtension('pdo_sqlite'))->getDependencies()));
t(fn() => (new ReflectionExtension('ctype'))->getDependencies() === []);
"##, r##"'standard'
'standard'
NULL
false
false
NULL
'SPL'
'Reflection'
'Core'
'json'
false
NULL
''
'CT'
true
'sleep'
'ReflectionException'
'ReflectionEnum'
true
'pdo=Required'
true
"##, 0);
}

#[test]
fn too_few_arguments_to_an_internal_method_speak_as_the_engine() {
    check(r##"function t($f) { try { $r = $f(); echo is_scalar($r) || $r === null ? var_export($r, true) : gettype($r), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

t(fn() => new ReflectionClass());
t(fn() => (new ReflectionClass('stdClass'))->getMethod());
t(fn() => (new ReflectionObject(new stdClass))->isSubclassOf());
t(fn() => new ReflectionMethod());
t(fn() => new ReflectionProperty());
t(fn() => new ReflectionExtension());
t(fn() => new RecursiveIteratorIterator());
t(fn() => new RecursiveTreeIterator());
t(fn() => new LimitIterator());
t(fn() => (new ArrayObject([]))->offsetGet());
t(fn() => new CachingIterator());
t(fn() => (new SplFixedArray(2))->offsetSet(1));
t(fn() => (new DateTime)->setDate(1));
class U extends ArrayObject { function __construct($a, $b) {} }
t(fn() => new U(1));
function uf($a) {} t(fn() => uf());
"##, r##"ArgumentCountError: ReflectionClass::__construct() expects exactly 1 argument, 0 given
ArgumentCountError: ReflectionClass::getMethod() expects exactly 1 argument, 0 given
ArgumentCountError: ReflectionClass::isSubclassOf() expects exactly 1 argument, 0 given
ArgumentCountError: ReflectionMethod::__construct() expects at least 1 argument, 0 given
ArgumentCountError: ReflectionProperty::__construct() expects exactly 2 arguments, 0 given
ArgumentCountError: ReflectionExtension::__construct() expects exactly 1 argument, 0 given
ArgumentCountError: RecursiveIteratorIterator::__construct() expects at least 1 argument, 0 given
ArgumentCountError: RecursiveTreeIterator::__construct() expects at least 1 argument, 0 given
ArgumentCountError: LimitIterator::__construct() expects at least 1 argument, 0 given
ArgumentCountError: ArrayObject::offsetGet() expects exactly 1 argument, 0 given
ArgumentCountError: CachingIterator::__construct() expects at least 1 argument, 0 given
ArgumentCountError: SplFixedArray::offsetSet() expects exactly 2 arguments, 1 given
ArgumentCountError: DateTime::setDate() expects exactly 3 arguments, 1 given
ArgumentCountError: Too few arguments to function U::__construct(), 1 passed in Command line code on line 17 and exactly 2 expected
ArgumentCountError: Too few arguments to function uf(), 0 passed in Command line code on line 18 and exactly 1 expected
"##, 0);
}

#[test]
fn reflection_judges_the_type_of_its_arguments() {
    check(r##"function t($f) { try { $r = $f(); echo is_scalar($r) || $r === null ? var_export($r, true) : gettype($r), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

t(fn() => new ReflectionClass([]));
t(fn() => (new ReflectionClass(null))->getName());
t(fn() => (new ReflectionClass('stdClass'))->getMethod([]));
t(fn() => (new ReflectionClass('stdClass'))->getProperty(new stdClass));
t(fn() => (new ReflectionClass('stdClass'))->newInstanceArgs('x'));
t(fn() => (new ReflectionClass('stdClass'))->isSubclassOf([]));
class S { static $p = 1; }
t(fn() => (new ReflectionClass('S'))->getStaticPropertyValue([]));
t(fn() => (new ReflectionClass('S'))->setStaticPropertyValue([], 1));
t(fn() => new ReflectionExtension([]));
t(fn() => new ReflectionConstant([]));
t(fn() => new ReflectionClassConstant([], 'A'));
t(fn() => new ReflectionEnum([]));
"##, r##"TypeError: ReflectionClass::__construct(): Argument #1 ($objectOrClass) must be of type object|string, array given

Deprecated: ReflectionClass::__construct(): Passing null to parameter #1 ($objectOrClass) of type object|string is deprecated in Command line code on line 4
ReflectionException: Class "" does not exist
TypeError: ReflectionClass::getMethod(): Argument #1 ($name) must be of type string, array given
TypeError: ReflectionClass::getProperty(): Argument #1 ($name) must be of type string, stdClass given
TypeError: ReflectionClass::newInstanceArgs(): Argument #1 ($args) must be of type array, string given
TypeError: ReflectionClass::isSubclassOf(): Argument #1 ($class) must be of type ReflectionClass|string, array given
TypeError: ReflectionClass::getStaticPropertyValue(): Argument #1 ($name) must be of type string, array given
TypeError: ReflectionClass::setStaticPropertyValue(): Argument #1 ($name) must be of type string, array given
TypeError: ReflectionExtension::__construct(): Argument #1 ($name) must be of type string, array given
TypeError: ReflectionConstant::__construct(): Argument #1 ($name) must be of type string, array given
TypeError: ReflectionClassConstant::__construct(): Argument #1 ($class) must be of type object|string, array given
TypeError: ReflectionEnum::__construct(): Argument #1 ($objectOrClass) must be of type object|string, array given
"##, 0);
}

#[test]
fn reflection_refuses_what_is_not_an_enum_or_a_case_and_prints_an_attribute() {
    check(r##"function t($f) { try { $r = $f(); echo is_scalar($r) || $r === null ? var_export($r, true) : gettype($r), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

enum Foo { case Bar; const Baz = self::Bar; const N = 1; } enum Bk: int { case One = 1; } class NotEnum {}
t(fn() => new ReflectionEnum('NotEnum'));
t(fn() => (new ReflectionEnum('Foo'))->getName());
t(fn() => new ReflectionEnumUnitCase('Foo', 'Baz'));
t(fn() => new ReflectionEnumUnitCase('Foo', 'N'));
t(fn() => (new ReflectionEnumUnitCase('Foo', 'Bar'))->getName());
t(fn() => new ReflectionEnumBackedCase('Foo', 'Bar'));
t(fn() => (new ReflectionEnumBackedCase('Bk', 'One'))->getBackingValue());
t(fn() => new ReflectionEnumBackedCase([], 'One'));
#[A1, A2(a: "foo", b: 1234), A3("foo", 1234, [1, 2], null, true, 1.5, ['k' => [1, 'z' => false], 3 => 'x'], [])]
function attributed() {}
foreach ((new ReflectionFunction('attributed'))->getAttributes() as $a) { echo $a; }
"##, r##"ReflectionException: Class "NotEnum" is not an enum
'Foo'
ReflectionException: Constant Foo::Baz is not a case
ReflectionException: Constant Foo::N is not a case
'Bar'
ReflectionException: Enum case Foo::Bar is not a backed case
1
TypeError: ReflectionEnumBackedCase::__construct(): Argument #1 ($class) must be of type object|string, array given
Attribute [ A1 ]
Attribute [ A2 ] {
  - Arguments [2] {
    Argument #0 [ a = 'foo' ]
    Argument #1 [ b = 1234 ]
  }
}
Attribute [ A3 ] {
  - Arguments [8] {
    Argument #0 [ 'foo' ]
    Argument #1 [ 1234 ]
    Argument #2 [ [1, 2] ]
    Argument #3 [ NULL ]
    Argument #4 [ true ]
    Argument #5 [ 1.5 ]
    Argument #6 [ ['k' => [0 => 1, 'z' => false], 3 => 'x'] ]
    Argument #7 [ [] ]
  }
}
"##, 0);
}

#[test]
fn reflection_objects_cannot_be_cloned_nor_serialized() {
    check(r##"function t($f) { try { $r = $f(); echo is_scalar($r) || $r === null ? var_export($r, true) : gettype($r), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class P { public $a; function m($x) {} const C = 1; }
foreach ([new ReflectionClass('P'), new ReflectionObject(new P), new ReflectionMethod('P', 'm'), new ReflectionProperty('P', 'a'), new ReflectionClassConstant('P', 'C'), new ReflectionFunction('strlen'), new ReflectionExtension('standard'), new ReflectionParameter(['P', 'm'], 0), new ReflectionException('x')] as $o) {
    t(fn() => get_class(clone $o));
    t(fn() => strlen(serialize($o)) > 0);
}
t(fn() => unserialize('O:15:"ReflectionClass":0:{}'));
t(fn() => unserialize('C:15:"ReflectionClass":0:{}'));
t(fn() => unserialize('O:18:"ReflectionProperty":0:{}'));
t(fn() => serialize([1, [new ReflectionClass('P')]]));
class RC extends ArrayObject {} t(fn() => strlen(serialize(new RC([1]))) > 0);
"##, r##"Error: Trying to clone an uncloneable object of class ReflectionClass
Exception: Serialization of 'ReflectionClass' is not allowed
Error: Trying to clone an uncloneable object of class ReflectionObject
Exception: Serialization of 'ReflectionObject' is not allowed
Error: Trying to clone an uncloneable object of class ReflectionMethod
Exception: Serialization of 'ReflectionMethod' is not allowed
Error: Trying to clone an uncloneable object of class ReflectionProperty
Exception: Serialization of 'ReflectionProperty' is not allowed
Error: Trying to clone an uncloneable object of class ReflectionClassConstant
Exception: Serialization of 'ReflectionClassConstant' is not allowed
Error: Trying to clone an uncloneable object of class ReflectionFunction
Exception: Serialization of 'ReflectionFunction' is not allowed
Error: Trying to clone an uncloneable object of class ReflectionExtension
Exception: Serialization of 'ReflectionExtension' is not allowed
Error: Trying to clone an uncloneable object of class ReflectionParameter
Exception: Serialization of 'ReflectionParameter' is not allowed
Error: Trying to clone an uncloneable object of class ReflectionException
true
Exception: Unserialization of 'ReflectionClass' is not allowed
Exception: Unserialization of 'ReflectionClass' is not allowed
Exception: Unserialization of 'ReflectionProperty' is not allowed
Exception: Serialization of 'ReflectionClass' is not allowed
true
"##, 0);
}

#[test]
fn reflection_says_what_can_be_instantiated_and_cloned() {
    check(r##"function t($f) { try { $r = $f(); echo is_scalar($r) || $r === null ? var_export($r, true) : gettype($r), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

abstract class Ab {} interface If_ {} trait Tr {} enum En { case A; }
class Priv { private function __construct() {} } class Prot { protected function __construct() {} } class Pub { public function __construct() {} } class None {}
class NoClone { private function __clone() {} } class Kid extends Priv {} final class Fin {}
foreach (['Ab', 'If_', 'Tr', 'En', 'Priv', 'Prot', 'Pub', 'None', 'NoClone', 'Kid', 'Fin', 'stdClass', 'ArrayObject', 'Closure', 'Iterator'] as $c) {
    $r = new ReflectionClass($c); echo $c, ' ', var_export($r->isInstantiable(), true), ' ', var_export($r->isCloneable(), true), "\n";
}
"##, r##"Ab false false
If_ false false
Tr false false
En false false
Priv false true
Prot false true
Pub true true
None true true
NoClone true false
Kid false true
Fin true true
stdClass true true
ArrayObject true true
Closure false true
Iterator false false
"##, 0);
}

#[test]
fn reflection_deprecates_what_the_engine_deprecates() {
    check(r##"function t($f) { try { $r = $f(); echo is_scalar($r) || $r === null ? var_export($r, true) : gettype($r), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class D { const K = 1; public $p; static $s = 1; function m(D $x) {} private function q() {} }
$rc = new ReflectionClass('D');
var_dump($rc->getConstant('K'), $rc->getConstant('missing'));
$rp = new ReflectionProperty('D', 'p'); $rp->setAccessible(true);
$rm = new ReflectionMethod('D', 'q'); $rm->setAccessible(true);
var_dump((new ReflectionParameter(['D', 'm'], 0))->getClass()->getName());
var_dump((new ReflectionMethod('D::m'))->getName(), ReflectionMethod::createFromMethodName('D::m')->getName());
$rs = new ReflectionProperty('D', 's'); $rs->setValue('x', 2); var_dump(D::$s); $rs->setValue(null, 3); var_dump(D::$s); $rs->setValue(new D, 4); var_dump(D::$s);
var_dump((new ReflectionFunction('strlen'))->isDisabled());
"##, r##"Deprecated: ReflectionClass::getConstant() for a non-existent constant is deprecated, use ReflectionClass::hasConstant() to check if the constant exists in Command line code on line 5
int(1)
bool(false)

Deprecated: Method ReflectionProperty::setAccessible() is deprecated since 8.5, as it has no effect since PHP 8.1 in Command line code on line 6

Deprecated: Method ReflectionMethod::setAccessible() is deprecated since 8.5, as it has no effect since PHP 8.1 in Command line code on line 7

Deprecated: Method ReflectionParameter::getClass() is deprecated since 8.0, use ReflectionParameter::getType() instead in Command line code on line 8
string(1) "D"

Deprecated: Calling ReflectionMethod::__construct() with 1 argument is deprecated, use ReflectionMethod::createFromMethodName() instead in Command line code on line 9
string(1) "m"
string(1) "m"

Deprecated: Calling ReflectionProperty::setValue() with a 1st argument which is not null or an object is deprecated in Command line code on line 10
int(2)
int(3)
int(4)

Deprecated: Method ReflectionFunction::isDisabled() is deprecated since 8.0, as ReflectionFunction can no longer be constructed for disabled functions in Command line code on line 11
bool(false)
"##, 0);
}
