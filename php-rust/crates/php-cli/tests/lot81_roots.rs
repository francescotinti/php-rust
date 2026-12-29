//! S-195, lot 81: reflection — the signatures of internal functions, Closure::__invoke, the docblock of a class
//! constant, a fiber that has not started or has ended.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn internal_functions_reflect_the_signature_php_gives_them() {
    check(r##"foreach (['array_unique', 'str_replace', 'array_map', 'sort', 'array_multisort', 'trim', 'json_encode', 'array_keys', 'clone'] as $f) {
  $r = new ReflectionFunction($f);
  echo $f, ' ', $r->getNumberOfParameters(), '/', $r->getNumberOfRequiredParameters(), ' ', $r->hasReturnType() ? $r->getReturnType() : '-', ' ', (int) $r->isInternal(), "\n";
  foreach ($r->getParameters() as $p) {
    echo '  ', $p, ' ', (int) $p->isPassedByReference(), (int) $p->canBePassedByValue();
    if ($p->isDefaultValueAvailable()) { echo ' ', json_encode($p->getDefaultValue()), ' ', var_export($p->getDefaultValueConstantName(), true); }
    echo "\n";
  }
}
$rf = new ReflectionFunction(strlen(...)); var_dump($rf->isAnonymous(), $rf->name, $rf->getNumberOfParameters());
var_dump((new ReflectionFunction('strftime'))->isDeprecated(), (new ReflectionFunction('strlen'))->isDeprecated(), (new ReflectionParameter('ord', 0))->name);
$t = (new ReflectionFunction('str_replace'))->getParameters()[0]->getType(); echo get_class($t), ' ', $t, ' ', (int) $t->allowsNull(), "\n";
const MY_K = 1; function mine($a, $b = MY_K) {} echo new ReflectionFunction('mine') instanceof ReflectionFunction ? (new ReflectionFunction('mine'))->getParameters()[1] : '', "\n";"##, r##"array_unique 2/1 array 1
  Parameter #0 [ <required> array $array ] 01
  Parameter #1 [ <optional> int $flags = SORT_STRING ] 01 2 'SORT_STRING'
str_replace 4/3 array|string 1
  Parameter #0 [ <required> array|string $search ] 01
  Parameter #1 [ <required> array|string $replace ] 01
  Parameter #2 [ <required> array|string $subject ] 01
  Parameter #3 [ <optional> &$count = null ] 10 null NULL
array_map 3/2 array 1
  Parameter #0 [ <required> ?callable $callback ] 01
  Parameter #1 [ <required> array $array ] 01
  Parameter #2 [ <optional> array ...$arrays ] 01
sort 2/1 true 1
  Parameter #0 [ <required> array &$array ] 10
  Parameter #1 [ <optional> int $flags = SORT_REGULAR ] 01 0 'SORT_REGULAR'
array_multisort 2/1 true 1
  Parameter #0 [ <required> &$array ] 11
  Parameter #1 [ <optional> &...$rest ] 11
trim 2/1 string 1
  Parameter #0 [ <required> string $string ] 01
  Parameter #1 [ <optional> string $characters = " \n\r\t\v\x00" ] 01 " \n\r\t\u000b\u0000" NULL
json_encode 3/1 string|false 1
  Parameter #0 [ <required> mixed $value ] 01
  Parameter #1 [ <optional> int $flags = 0 ] 01 0 NULL
  Parameter #2 [ <optional> int $depth = 512 ] 01 512 NULL
array_keys 3/1 array 1
  Parameter #0 [ <required> array $array ] 01
  Parameter #1 [ <optional> mixed $filter_value = <default> ] 01
  Parameter #2 [ <optional> bool $strict = false ] 01 false NULL
clone 2/1 object 1
  Parameter #0 [ <required> object $object ] 01
  Parameter #1 [ <optional> array $withProperties = [] ] 01 [] NULL
bool(false)
string(6) "strlen"
int(1)
bool(true)
bool(false)
string(9) "character"
ReflectionUnionType array|string 0
Parameter #1 [ <optional> $b = MY_K ]"##, 0);
}

#[test]
fn closure_invoke_is_a_method_of_every_closure() {
    check(r##"$c = function($a, $b = 0) { return "c:$a"; };
$d = function($x) { return "d:$x"; };
function sh($m) { echo get_class($m), ' ', $m->class, '::', $m->name, ' n=', $m->getNumberOfParameters(), ' req=', $m->getNumberOfRequiredParameters(), ' int=', var_export($m->isInternal(), true), ' file=', var_export($m->getFileName(), true), "\n"; }
foreach ([new ReflectionClass('closure'), new ReflectionClass($c), new ReflectionObject($c)] as $i => $rc) {
  echo "-- $i ", $rc->name, "\n";
  var_dump($rc->hasMethod('__invoke'), $rc->hasMethod('__INVOKE'));
  sh($rc->getMethod('__invoke')); sh($rc->getMethod('__INVOKE'));
  foreach ($rc->getMethods() as $m) if ($m->name == '__invoke') sh($m);
}
$m = (new ReflectionClass('Closure'))->getMethod('__invoke');
echo $m->invoke($c, 1), ' ', $m->invoke($d, 2), ' ', $m->invokeArgs($d, [3]), "\n";
try { echo $m->invoke(new stdClass, 1), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
$m = new ReflectionMethod($c, '__invoke'); sh($m);
echo $m->invoke($d, 5), "\n";
$g = $m->getClosure($c); echo $g(7), ' ', $g->__invoke(8), ' ', var_export($g === $c, true), "\n";
try { $m->getClosure(); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
echo $m;
echo (new ReflectionClass('Closure'))->getMethod('__invoke');
var_dump($m->getParameters()[1]->isDefaultValueAvailable(), $m->getParameters()[1]->isOptional());
try { var_dump($m->getParameters()[1]->getDefaultValue()); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
$p = new ReflectionParameter([$c, '__invoke'], 1); echo $p->name, ' ', var_export($p->isOptional(), true), ' ', get_class($p->getDeclaringFunction()), ' ', $p->getDeclaringFunction()->name, ' ', var_export($p->getDeclaringClass()?->name, true), "\n";
try { new ReflectionParameter([$c, '__invoke'], 'zz'); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
$p = new ReflectionParameter($c, 'b'); $f = $p->getDeclaringFunction(); echo get_class($f), ' ', $f->getNumberOfParameters(), ' ', var_export($p->getDeclaringClass(), true), "\n";
$ps = (new ReflectionMethod($c, '__invoke'))->getParameters(); $f = $ps[0]->getDeclaringFunction(); echo get_class($f), ' ', $f->name, ' ', $f->class, ' ', $f->getNumberOfParameters(), "\n";
try { echo (new ReflectionMethod($c, '__invoke'))->getPrototype(); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { new ReflectionMethod('Closure', '__invoke'); echo "ok\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
$st = static fn(int ...$r): int => 1; echo new ReflectionMethod($st, '__invoke');"##, r##"-- 0 Closure
bool(true)
bool(true)
ReflectionMethod Closure::__invoke n=0 req=0 int=true file=false
ReflectionMethod Closure::__invoke n=0 req=0 int=true file=false
ReflectionMethod Closure::__invoke n=0 req=0 int=true file=false
-- 1 Closure
bool(true)
bool(true)
ReflectionMethod Closure::__invoke n=0 req=0 int=true file=false
ReflectionMethod Closure::__invoke n=0 req=0 int=true file=false
ReflectionMethod Closure::__invoke n=0 req=0 int=true file=false
-- 2 Closure
bool(true)
bool(true)
ReflectionMethod Closure::__invoke n=2 req=1 int=true file=false
ReflectionMethod Closure::__invoke n=2 req=1 int=true file=false
ReflectionMethod Closure::__invoke n=2 req=1 int=true file=false
c:1 d:2 d:3
ReflectionException: Given object is not an instance of the class this method was declared in
ReflectionMethod Closure::__invoke n=2 req=1 int=true file=false
d:5
c:7 c:8 true
ValueError: ReflectionMethod::getClosure(): Argument #1 ($object) cannot be null for non-static methods
Method [ <internal> public method __invoke ] {

  - Parameters [2] {
    Parameter #0 [ <required> $a ]
    Parameter #1 [ <optional> $b = <default> ]
  }
}
Method [ <internal> public method __invoke ] {
}
bool(false)
bool(true)
ReflectionException: Internal error: Failed to retrieve the default value
b true ReflectionMethod __invoke 'Closure'
ReflectionException: The parameter specified by its name could not be found
ReflectionFunction 2 NULL
ReflectionMethod __invoke Closure 2
ReflectionException: Method Closure::__invoke does not have a prototype
ReflectionException: Method Closure::__invoke() does not exist
Method [ <internal> public method __invoke ] {

  - Parameters [1] {
    Parameter #0 [ <optional> int ...$r ]
  }
  - Return [ int ]
}"##, 0);
}

#[test]
fn a_class_constant_takes_the_docblock_written_before_its_name() {
    check(r##"class T {
    public const bool /** d1 */ PUB = true;
    /** d2 */
    protected const PROT = 4;
    private const PRIV = "k";
    /** d3 */ const A = 1, B = 2;
    const C = 1, /** d4 */ D = 2, E = 3;
    /** d5 */
    #[X] const F = 1;
    /** d8 */
    public function m() {}
    const I = 3;
    /** d9 */
    public $p;
    const J = 4;
}
interface In { /** i1 */ const Q = 1; }
enum En { case X; /** e3 */ const K = 1; }
foreach (['T', 'In'] as $c) foreach ((new ReflectionClass($c))->getReflectionConstants() as $k) { echo $c, '::', $k->name, ' ', var_export($k->getDocComment(), true), "\n"; }
echo var_export((new ReflectionClassConstant('En', 'K'))->getDocComment(), true), ' ', var_export((new ReflectionMethod('T', 'm'))->getDocComment(), true), ' ', var_export((new ReflectionProperty('T', 'p'))->getDocComment(), true), "\n";"##, r##"T::PUB '/** d1 */'
T::PROT '/** d2 */'
T::PRIV false
T::A '/** d3 */'
T::B false
T::C false
T::D '/** d4 */'
T::E false
T::F '/** d5 */'
T::I false
T::J false
In::Q '/** i1 */'
'/** e3 */' '/** d8 */' '/** d9 */'"##, 0);
}

#[test]
fn a_fiber_not_started_or_ended_gives_no_information() {
    check(r##"$f = new Fiber(function () { Fiber::suspend(1); });
$r = new ReflectionFiber($f);
$all = ['getTrace', 'getExecutingFile', 'getExecutingLine', 'getCallable', 'getFiber'];
foreach ($all as $m) { try { $v = $r->$m(); echo $m, ' ok ', is_object($v) ? get_class($v) : gettype($v), "\n"; } catch (Throwable $e) { echo $m, ' ', get_class($e), ': ', $e->getMessage(), "\n"; } }
$f->start();
foreach (['getExecutingLine', 'getCallable'] as $m) { try { $v = $r->$m(); echo $m, ' ok ', is_object($v) ? get_class($v) : $v, "\n"; } catch (Throwable $e) { echo $m, ' ', get_class($e), ': ', $e->getMessage(), "\n"; } }
$f->resume();
foreach ($all as $m) { try { $v = $r->$m(); echo $m, ' ok ', is_object($v) ? get_class($v) : gettype($v), "\n"; } catch (Throwable $e) { echo $m, ' ', get_class($e), ': ', $e->getMessage(), "\n"; } }"##, r##"getTrace Error: Cannot fetch information from a fiber that has not been started or is terminated
getExecutingFile Error: Cannot fetch information from a fiber that has not been started or is terminated
getExecutingLine Error: Cannot fetch information from a fiber that has not been started or is terminated
getCallable ok Closure
getFiber ok Fiber
getExecutingLine ok 1
getCallable ok Closure
getTrace Error: Cannot fetch information from a fiber that has not been started or is terminated
getExecutingFile Error: Cannot fetch information from a fiber that has not been started or is terminated
getExecutingLine Error: Cannot fetch information from a fiber that has not been started or is terminated
getCallable Error: Cannot fetch the callable from a fiber that has terminated
getFiber ok Fiber"##, 0);
}
