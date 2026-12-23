//! S-195, lot 35: the line of a call, generator names with their class, the message of an uncaught exception held by reference, fiber.stack_size, the file name of eval()'d code
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn line_fn() {
    check(r##"function t() { echo (new Exception)->getTraceAsString(), "\n"; }
t
(
  1,
  2
);
echo implode(
  ",",
  [__LINE__]
), "\n";
function g() { return debug_backtrace()[0]["line"]; }
echo g(

), "|", g(
  g(
  ),
  3
), "\n";"##, r##"#0 Command line code(2): t(1, 2)
#1 {main}
9
12|14"##, 0);
}

#[test]
fn line_method() {
    check(r##"function t() { echo (new Exception)->getTraceAsString(), "\n"; }
class A { function m() { t(); return $this; } static function s() { t(); } function __construct() { t(); } function __invoke() { t(); } }
$a = new
  A
  (
    1
  );
$a
  ->
  m
  (
    1
  )
  ->
  m
  (
  );
A
  ::
  s
  (
    3
  );
$a
  ?->
  m
  (
  );
$n = "m";
$a
  ->
  $n
  (
    7
  );"##, r##"#0 Command line code(2): t()
#1 Command line code(4): A->__construct(1)
#2 {main}
#0 Command line code(2): t()
#1 Command line code(10): A->m(1)
#2 {main}
#0 Command line code(2): t()
#1 Command line code(15): A->m()
#2 {main}
#0 Command line code(2): t()
#1 Command line code(20): A::s(3)
#2 {main}
#0 Command line code(2): t()
#1 Command line code(26): A->m()
#2 {main}
#0 Command line code(2): t()
#1 Command line code(32): A->m(7)
#2 {main}"##, 0);
}

#[test]
fn line_dynamic() {
    check(r##"function t() { echo (new Exception)->getTraceAsString(), "\n"; }
class A { function m() { t(); } function __invoke() { t(); } }
$a = new A;
$f = "t";
$f
(
  1
);
"t"
(
  2
);
$a
(
  1
);
[$a, "m"]
(
  5
);
$c = t
  (
    ...
  );
$c
(
);"##, r##"#0 Command line code(6): t(1)
#1 {main}
#0 Command line code(10): t(2)
#1 {main}
#0 Command line code(2): t()
#1 Command line code(14): A->__invoke(1)
#2 {main}
#0 Command line code(2): t()
#1 Command line code(18): A->m(5)
#2 {main}
#0 Command line code(26): t()
#1 {main}"##, 0);
}

#[test]
fn line_errors() {
    check(r##"function t($c){ try { $c(); } catch (Throwable $e) { echo get_class($e), ":", $e->getLine(), "|", $e->getMessage(), "|", explode("\n", $e->getTraceAsString())[0], "\n"; } }
function g($a){}
t(function(){ g(
); });
t(function(){ strrev(
  []
); });
t(function(){ array_map(
  "nope",
  []
); });
t(function(){ intdiv(
  1,
  0
); });
t(function(){ nofn
(
  1
); });
t(function(){ $o = null; $o
  ->
  m
  (
    1
  ); });
t(function(){ new
  Nope
  (
    1
  ); });
trigger_error
(
  "w1"
);"##, r##"ArgumentCountError:2|Too few arguments to function g(), 0 passed in Command line code on line 3 and exactly 1 expected|#0 Command line code(3): g()
TypeError:5|strrev(): Argument #1 ($string) must be of type string, array given|#0 Command line code(5): strrev(Array)
TypeError:8|array_map(): Argument #1 ($callback) must be a valid callback or null, function "nope" not found or invalid function name|#0 Command line code(8): array_map('nope', Array)
DivisionByZeroError:12|Division by zero|#0 Command line code(12): intdiv(1, 0)
Error:16|Call to undefined function nofn()|#0 Command line code(1): {closure:Command line code:16}()
Error:22|Call to a member function m() on null|#0 Command line code(1): {closure:Command line code:20}()
Error:27|Class "Nope" not found|#0 Command line code(1): {closure:Command line code:26}()

Notice: w1 in Command line code on line 31"##, 0);
}

#[test]
fn line_sending() {
    check(r##"class K{function m($a=0,$b=0){} static function s($a=0){} function __construct($a=0){}}
function f($a=0){}
function t($c){ try { $c(); } catch (Throwable $e) { echo get_class($e), ":", $e->getLine(), "|", $e->getMessage(), "\n"; } }
t(function(){ f(
  x: 1
); });
t(function(){ (new K)->m(
  x: 1
); });
t(function(){ K::s(
  x: 1
); });
t(function(){ new K(
  x: 1
); });
t(function(){ f(
  ...5
); });
t(function(){ $o = new K; $o->m(
  ...[1],
  ...["a" => 2]
); });
echo strlen
(
  $undef1
), "\n";"##, r##"Error:5|Unknown named parameter $x
Error:8|Unknown named parameter $x
Error:11|Unknown named parameter $x
Error:14|Unknown named parameter $x
TypeError:17|Only arrays and Traversables can be unpacked, int given
Error:21|Named parameter $a overwrites previous argument

Warning: Undefined variable $undef1 in Command line code on line 25

Deprecated: strlen(): Passing null to parameter #1 ($string) of type string is deprecated in Command line code on line 25
0"##, 0);
}

#[test]
fn line_not_passed() {
    check(r##"class K{function m($a,$b,$c=0){}}
try { (new K)->m(
 c:1,
 a:2); } catch (Error $e) { echo $e->getLine(), "|", $e->getTraceAsString(), "\n"; }"##, r##"1|#0 Command line code(4): K->m(2, NULL, 1)
#1 {main}"##, 0);
}

#[test]
fn gen_name() {
    check(r##"class P { function gen(){ yield 1; } } class C extends P { use T; } trait T { function tg(){ yield 1; } static function ts(){ yield 2; } } function g(){ yield 1; } $c=new C; var_dump($c->gen(), $c->tg(), C::ts(), g(), (function(){ yield 1; })()); print_r($c->gen()); $cl = function(){ yield 1; }; print_r($cl->call($c)); class D { function m(){ return (fn() => yield 1)(); } } var_dump((new D)->m()); $r=new ReflectionGenerator(g()); var_dump($r->getFunction()->name);"##, r##"object(Generator)#2 (1) {
  ["function"]=>
  string(6) "P::gen"
}
object(Generator)#3 (1) {
  ["function"]=>
  string(5) "C::tg"
}
object(Generator)#4 (1) {
  ["function"]=>
  string(5) "C::ts"
}
object(Generator)#5 (1) {
  ["function"]=>
  string(1) "g"
}
object(Generator)#7 (1) {
  ["function"]=>
  string(29) "{closure:Command line code:1}"
}
Generator Object
(
    [function] => P::gen
)
Generator Object
(
    [function] => C::{closure:Command line code:1}
)
object(Generator)#4 (1) {
  ["function"]=>
  string(21) "D::{closure:D::m():1}"
}
string(1) "g""##, 0);
}

#[test]
fn msg_by_ref() {
    check(r##"class MyException extends Exception { public function __construct(&$msg) { $this->message =& $msg; } } $msg = "Message"; try { throw new MyException($msg); } catch (Exception $e) { echo $e->getMessage(), "\n"; } throw new MyException($msg);"##, r##"Message

Fatal error: Uncaught MyException: Message in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn fiber_stack() {
    check(r##"var_dump(ini_get("fiber.stack_size"), ini_set("fiber.stack_size","-1"), ini_get("fiber.stack_size")); $f = new Fiber(function(){ echo "in\n"; }); $f->start(); var_dump(ini_set("fiber.stack_size","")); try { $f = new Fiber(function(){ echo "in\n"; }); $f->start(); } catch (Throwable $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } var_dump(ini_set("fiber.stack_size","32767")); try { $f = new Fiber(function(){}); $f->start(); } catch (Throwable $e) { echo get_class($e),": ",$e->getMessage(),"\n"; }"##, r##"Warning: fiber.stack_size must be a positive number in Command line code on line 1
string(0) ""
bool(false)
string(0) ""
in
string(0) ""
Exception: Fiber stack size is too small, it needs to be at least 32768 bytes
string(0) ""
Exception: Fiber stack size is too small, it needs to be at least 32768 bytes"##, 0);
}

#[test]
fn eval_file() {
    check(r##"function ev($s){ return eval($s); }
echo ev("return __FILE__;"),"\n";
echo eval("return __LINE__ . __FUNCTION__;"),"\n";
eval("eval('echo __FILE__, PHP_EOL;');");
try { eval("\n +;"); } catch (ParseError $e) { echo $e->getFile(),":",$e->getLine(),"\n"; }
eval("function ff(){ return (new ReflectionFunction('ff'))->getFileName(); } function th(){ throw new Exception('x'); }"); echo ff(),"\n"; try { th(); } catch (Exception $e) { echo $e->getFile(), "|", $e->getTraceAsString(), "\n"; } eval("trigger_error('w');"); eval("class Foo {}"); eval("class Foo {}");"##, r##"Command line code(1) : eval()'d code
1
Command line code(4) : eval()'d code(1) : eval()'d code
Command line code(5) : eval()'d code:2
Command line code(6) : eval()'d code
Command line code(6) : eval()'d code|#0 Command line code(6): th()
#1 {main}

Notice: w in Command line code(6) : eval()'d code on line 1

Fatal error: Cannot redeclare class Foo (previously declared in Command line code(6) : eval()'d code:1) in Command line code(6) : eval()'d code on line 1
Stack trace:
#0 Command line code(6): eval()
#1 {main}"##, 255);
}
