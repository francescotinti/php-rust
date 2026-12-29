//! S-195, lot 79: reflection — what the constructors of ReflectionFunction and ReflectionMethod accept, a
//! ReflectionEnum for an enum, a typed static still uninitialized.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn reflection_function_wants_a_closure_or_a_name() {
    check(r##"function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
function uf($a) {}
t(fn() => (new ReflectionFunction(function() {}))->isAnonymous());
t(fn() => (new ReflectionFunction('uf'))->isAnonymous());
t(fn() => (new ReflectionFunction(uf(...)))->name);
t(fn() => new ReflectionFunction([1, 2, 3]));
t(fn() => new ReflectionFunction([]));
t(fn() => new ReflectionFunction(1));
t(fn() => new ReflectionFunction(1.5));
t(fn() => new ReflectionFunction(true));
t(fn() => new ReflectionFunction(new stdClass));
t(fn() => new ReflectionFunction());
t(fn() => new ReflectionFunction(1, 2));
t(fn() => new ReflectionFunction('nonExistentFunction'));"##, r##"true
false
'uf'
TypeError: ReflectionFunction::__construct(): Argument #1 ($function) must be of type Closure|string, array given
TypeError: ReflectionFunction::__construct(): Argument #1 ($function) must be of type Closure|string, array given
ReflectionException: Function 1() does not exist
ReflectionException: Function 1.5() does not exist
ReflectionException: Function 1() does not exist
TypeError: ReflectionFunction::__construct(): Argument #1 ($function) must be of type Closure|string, stdClass given
ArgumentCountError: ReflectionFunction::__construct() expects exactly 1 argument, 0 given
ArgumentCountError: ReflectionFunction::__construct() expects exactly 1 argument, 2 given
ReflectionException: Function nonExistentFunction() does not exist"##, 0);
}

#[test]
fn reflection_hands_out_a_reflection_enum_for_an_enum() {
    check(r##"function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
enum E { case A; function foo() {} const K = 1; public static function sm($p) {} } class C { function foo($p) {} const K = 1; public $x; }
t(fn() => (new ReflectionEnum(E::class))->getMethod('foo')->getDeclaringClass());
t(fn() => (new ReflectionClass(E::class))->getMethod('foo')->getDeclaringClass());
t(fn() => (new ReflectionMethod('E', 'foo'))->getDeclaringClass());
t(fn() => (new ReflectionMethod('E', 'cases'))->getDeclaringClass());
t(fn() => (new ReflectionClassConstant('E', 'K'))->getDeclaringClass());
t(fn() => (new ReflectionClassConstant('E', 'A'))->getDeclaringClass());
t(fn() => (new ReflectionEnumUnitCase('E', 'A'))->getEnum());
t(fn() => (new ReflectionEnumUnitCase('E', 'A'))->getDeclaringClass());
t(fn() => (new ReflectionMethod('E', 'sm'))->getParameters()[0]->getDeclaringClass());
t(fn() => (new ReflectionProperty('E', 'name'))->getDeclaringClass());
t(fn() => (new ReflectionMethod('C', 'foo'))->getDeclaringClass());
t(fn() => (new ReflectionMethod('C', 'foo'))->getParameters()[0]->getDeclaringClass());
t(fn() => (new ReflectionClassConstant('C', 'K'))->getDeclaringClass());
t(fn() => (new ReflectionProperty('C', 'x'))->getDeclaringClass());
t(fn() => (new ReflectionMethod('E', 'foo'))->getDeclaringClass()->getName());"##, r##"ReflectionEnum
ReflectionEnum
ReflectionEnum
ReflectionEnum
ReflectionEnum
ReflectionEnum
ReflectionEnum
ReflectionEnum
ReflectionEnum
ReflectionEnum
ReflectionClass
ReflectionClass
ReflectionClass
ReflectionClass
'E'"##, 0);
}

#[test]
fn an_uninitialized_typed_static_read_through_reflection_is_the_engines_error() {
    check(r##"function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
class Bug { private static $untyped; private static int $typed1; private static int $typed2 = 3; public int $inst; public static ?Bug $o; }
class Sub extends Bug { public static string $own; }
$rc = new ReflectionClass(Bug::class); $rs = new ReflectionClass('Sub');
t(fn() => $rc->getStaticPropertyValue('untyped'));
t(fn() => $rc->getStaticPropertyValue('typed1'));
t(fn() => $rc->getStaticPropertyValue('typed1', 1));
t(fn() => $rc->getStaticPropertyValue('typed2'));
t(fn() => $rc->getStaticPropertyValue('typed2', 9));
t(fn() => $rc->getStaticPropertyValue('nope'));
t(fn() => $rc->getStaticPropertyValue('nope', 7));
t(fn() => $rc->getStaticPropertyValue('inst'));
t(fn() => $rc->getStaticPropertyValue('inst', 5));
t(fn() => $rc->getStaticPropertyValue('o'));
t(fn() => $rs->getStaticPropertyValue('own'));
t(fn() => $rs->getStaticPropertyValue('o'));
t(fn() => $rs->getStaticPropertyValue('o', 'd'));
t(fn() => array_keys($rc->getStaticProperties()));"##, r##"NULL
Error: Typed property Bug::$typed1 must not be accessed before initialization
1
3
3
ReflectionException: Property Bug::$nope does not exist
7
ReflectionException: Property Bug::$inst does not exist
5
Error: Typed property Bug::$o must not be accessed before initialization
Error: Typed property Sub::$own must not be accessed before initialization
Error: Typed property Sub::$o must not be accessed before initialization
'd'
array (
  0 => 'untyped',
  1 => 'typed2',
)"##, 0);
}

#[test]
fn reflection_method_wants_a_valid_method_name() {
    check(r##"set_error_handler(function ($n, $m) { echo "[$n:$m]\n"; return true; });
function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
class TM { function m() {} static function s() {} }
foreach (["", 1, "::", "a::", "::b", "a::b", "TM::m", "TM::zz", "TM", true] as $val) {
  t(fn() => (new ReflectionMethod($val))->name);
  t(fn() => ReflectionMethod::createFromMethodName($val)->name);
}
foreach ([["", ""], [1, ""], ["", 1], ['TM', 'm'], ['TM', 'zz'], [[], 'zz'], [new TM, 's'], ['TM::m', null], [new TM, null]] as [$a, $b]) { t(fn() => (new ReflectionMethod($a, $b))->name); }
t(fn() => (new ReflectionMethod(new TM))->name);
t(fn() => new ReflectionMethod());
t(fn() => new ReflectionMethod('TM', 'm', 3));"##, r##"[8192:Calling ReflectionMethod::__construct() with 1 argument is deprecated, use ReflectionMethod::createFromMethodName() instead]
ReflectionException: ReflectionMethod::__construct(): Argument #1 ($objectOrMethod) must be a valid method name
ReflectionException: ReflectionMethod::createFromMethodName(): Argument #1 ($method) must be a valid method name
[8192:Calling ReflectionMethod::__construct() with 1 argument is deprecated, use ReflectionMethod::createFromMethodName() instead]
ReflectionException: ReflectionMethod::__construct(): Argument #1 ($objectOrMethod) must be a valid method name
ReflectionException: ReflectionMethod::createFromMethodName(): Argument #1 ($method) must be a valid method name
[8192:Calling ReflectionMethod::__construct() with 1 argument is deprecated, use ReflectionMethod::createFromMethodName() instead]
ReflectionException: Class "" does not exist
ReflectionException: Class "" does not exist
[8192:Calling ReflectionMethod::__construct() with 1 argument is deprecated, use ReflectionMethod::createFromMethodName() instead]
ReflectionException: Class "a" does not exist
ReflectionException: Class "a" does not exist
[8192:Calling ReflectionMethod::__construct() with 1 argument is deprecated, use ReflectionMethod::createFromMethodName() instead]
ReflectionException: Class "" does not exist
ReflectionException: Class "" does not exist
[8192:Calling ReflectionMethod::__construct() with 1 argument is deprecated, use ReflectionMethod::createFromMethodName() instead]
ReflectionException: Class "a" does not exist
ReflectionException: Class "a" does not exist
[8192:Calling ReflectionMethod::__construct() with 1 argument is deprecated, use ReflectionMethod::createFromMethodName() instead]
'm'
'm'
[8192:Calling ReflectionMethod::__construct() with 1 argument is deprecated, use ReflectionMethod::createFromMethodName() instead]
ReflectionException: Method TM::zz() does not exist
ReflectionException: Method TM::zz() does not exist
[8192:Calling ReflectionMethod::__construct() with 1 argument is deprecated, use ReflectionMethod::createFromMethodName() instead]
ReflectionException: ReflectionMethod::__construct(): Argument #1 ($objectOrMethod) must be a valid method name
ReflectionException: ReflectionMethod::createFromMethodName(): Argument #1 ($method) must be a valid method name
[8192:Calling ReflectionMethod::__construct() with 1 argument is deprecated, use ReflectionMethod::createFromMethodName() instead]
ReflectionException: ReflectionMethod::__construct(): Argument #1 ($objectOrMethod) must be a valid method name
ReflectionException: ReflectionMethod::createFromMethodName(): Argument #1 ($method) must be a valid method name
ReflectionException: Class "" does not exist
ReflectionException: Class "1" does not exist
ReflectionException: Class "" does not exist
'm'
ReflectionException: Method TM::zz() does not exist
TypeError: ReflectionMethod::__construct(): Argument #1 ($objectOrMethod) must be of type object|string, array given
's'
'm'
ValueError: ReflectionMethod::__construct(): Argument #2 ($method) cannot be null when argument #1 ($objectOrMethod) is an object
[8192:Calling ReflectionMethod::__construct() with 1 argument is deprecated, use ReflectionMethod::createFromMethodName() instead]
ValueError: ReflectionMethod::__construct(): Argument #2 ($method) cannot be null when argument #1 ($objectOrMethod) is an object
ArgumentCountError: ReflectionMethod::__construct() expects at least 1 argument, 0 given
ArgumentCountError: ReflectionMethod::__construct() expects at most 2 arguments, 3 given"##, 0);
}
