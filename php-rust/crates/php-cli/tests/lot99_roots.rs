//! S-195, lot 99: the ini directive disable_functions, the traces of suspended generators and fibers in reflection, the
//! deprecation of relative callables where PHP raises it, ArrayObject::ARRAY_AS_PROPS, ArrayObject over an object or over
//! itself, the live iterator of ArrayObject. Expected output and exit code = PHP 8.5.7.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(ini: &[&str], script: &str, expected: &str, code: i32) {
    let mut cmd = Command::new(env!("CARGO_BIN_EXE_phpr"));
    cmd.env_clear().args(["-d", "display_errors=1", "-d", "error_reporting=-1", "-d", "log_errors=0"]);
    for i in ini {
        cmd.arg("-d").arg(i);
    }
    let out = cmd.arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn r1_a() {
    check(
        &["disable_functions=asort,strlen,nosuchfn"],
        r###"var_dump(function_exists("asort"), function_exists("ksort"), is_callable("asort"));"###,
        r###"bool(false)
bool(true)
bool(false)"###,
        0,
    );
}

#[test]
fn r1_assert_off() {
    check(
        &["zend.assertions=1", "disable_functions=assert"],
        r###"try { assert(false && "Is this evaluated?"); } catch (Throwable $e) { echo $e::class, ": ", $e->getMessage(), PHP_EOL; }"###,
        r###"Error: Call to undefined function assert()"###,
        0,
    );
}

#[test]
fn r1_b() {
    check(
        &["disable_functions=asort,strlen,nosuchfn"],
        r###"$a=new ArrayObject([2,1]);try{$a->asort();}catch(Error $e){echo get_class($e),": ",$e->getMessage(),"\n";} $a->ksort(); echo "ok";"###,
        r###"Error: Cannot call method asort when function asort is disabled
ok"###,
        0,
    );
}

#[test]
fn r1_c() {
    check(
        &["disable_functions=asort,strlen,nosuchfn"],
        r###"try{$x=[2,1];asort($x);}catch(Error $e){echo get_class($e),": ",$e->getMessage(),"\n";}"###,
        r###"Error: Call to undefined function asort()"###,
        0,
    );
}

#[test]
fn r1_compiled_forms() {
    check(
        &["disable_functions=strlen,count,is_string,in_array,sprintf,defined,func_get_args,array_key_exists"],
        r###"$s="abc";
try{echo strlen($s);}catch(Error $e){echo $e->getMessage(),"\n";}
try{echo count([1]);}catch(Error $e){echo $e->getMessage(),"\n";}
try{var_dump(is_string($s));}catch(Error $e){echo $e->getMessage(),"\n";}
try{var_dump(in_array(1,[1]));}catch(Error $e){echo $e->getMessage(),"\n";}
try{echo sprintf("%d",3),"\n";}catch(Error $e){echo $e->getMessage(),"\n";}
try{var_dump(defined("PHP_VERSION"));}catch(Error $e){echo $e->getMessage(),"\n";}
try{var_dump(func_get_args());}catch(Error $e){echo $e->getMessage(),"\n";}
try{var_dump(array_key_exists(1,[1=>1]));}catch(Error $e){echo $e->getMessage(),"\n";}"###,
        r###"Call to undefined function strlen()
Call to undefined function count()
Call to undefined function is_string()
Call to undefined function in_array()
Call to undefined function sprintf()
Call to undefined function defined()
Call to undefined function func_get_args()
Call to undefined function array_key_exists()"###,
        0,
    );
}

#[test]
fn r1_d() {
    check(
        &["disable_functions=asort,strlen,nosuchfn"],
        r###"var_dump(ini_get("disable_functions")); var_dump(in_array("asort", get_defined_functions()["internal"]));"###,
        r###"string(21) "asort,strlen,nosuchfn"
bool(false)"###,
        0,
    );
}

#[test]
fn r1_f() {
    check(
        &["disable_functions=asort,strlen,nosuchfn"],
        r###"try{call_user_func("asort",[1]);}catch(Error $e){echo get_class($e),": ",$e->getMessage(),"\n";} try{array_map("asort",[[1]]);}catch(Error $e){echo get_class($e),": ",$e->getMessage(),"\n";}"###,
        r###"TypeError: call_user_func(): Argument #1 ($callback) must be a valid callback, function "asort" not found or invalid function name
TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, function "asort" not found or invalid function name"###,
        0,
    );
}

#[test]
fn r1_fcc() {
    check(
        &["disable_functions=strlen"],
        r###"try{$f=strlen(...);echo $f("ab");}catch(Error $e){echo get_class($e),": ",$e->getMessage(),"\n";}
try{$f="strlen";echo $f("ab");}catch(Error $e){echo get_class($e),": ",$e->getMessage(),"\n";}
try{echo Closure::fromCallable("strlen")("ab");}catch(Error $e){echo get_class($e),": ",$e->getMessage(),"\n";}
var_dump(is_callable("strlen"),function_exists("STRLEN"));"###,
        r###"Error: Call to undefined function strlen()
Error: Call to undefined function strlen()
TypeError: Failed to create closure from callable: function "strlen" not found or invalid function name
bool(false)
bool(false)"###,
        0,
    );
}

#[test]
fn r1_g() {
    check(
        &["disable_functions=asort,strlen,nosuchfn"],
        r###"try{$r=new ReflectionFunction("asort");echo "has";}catch(Exception $e){echo get_class($e),": ",$e->getMessage(),"\n";}"###,
        r###"ReflectionException: Function asort() does not exist"###,
        0,
    );
}

#[test]
fn r1_h() {
    check(
        &["disable_functions=asort,ksort,uasort,uksort,natsort,natcasesort"],
        r###"$i=new ArrayIterator([2,1]);foreach(["asort","ksort","uasort","uksort","natsort","natcasesort"] as $m){try{$m[0]=="u"?$i->$m(fn($a,$b)=>0):$i->$m();echo "$m ok\n";}catch(Error $e){echo $e->getMessage(),"\n";}}"###,
        r###"Cannot call method asort when function asort is disabled
Cannot call method ksort when function ksort is disabled
Cannot call method uasort when function uasort is disabled
Cannot call method uksort when function uksort is disabled
Cannot call method natsort when function natsort is disabled
Cannot call method natcasesort when function natcasesort is disabled"###,
        0,
    );
}

#[test]
fn r1_i() {
    check(
        &["disable_functions=asort,strlen,nosuchfn"],
        r###"var_dump(ini_set("disable_functions","strlen")); echo strlen("abc");"###,
        r###"bool(false)

Fatal error: Uncaught Error: Call to undefined function strlen() in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"###,
        255,
    );
}

#[test]
fn r1_j() {
    check(
        &["disable_functions=asort,strlen,nosuchfn"],
        r###"echo strtoupper("a"); try{echo strlen("abc");}catch(Error $e){echo $e->getMessage();}"###,
        r###"ACall to undefined function strlen()"###,
        0,
    );
}

#[test]
fn r1_namespaced() {
    check(
        &["disable_functions=strlen"],
        r###"namespace N;
try{echo strlen("ab");}catch(\Error $e){echo $e->getMessage(),"\n";}
try{echo \strlen("ab");}catch(\Error $e){echo $e->getMessage(),"\n";}
function strlen($s){return "mine";}"###,
        r###"mineCall to undefined function strlen()"###,
        0,
    );
}

#[test]
fn r1_spaces_case() {
    check(
        &["disable_functions= strlen , STRTOUPPER,,trim"],
        r###"var_dump(function_exists("strlen"),function_exists("strtoupper"),function_exists("trim"),function_exists("count"));"###,
        r###"bool(false)
bool(true)
bool(false)
bool(true)"###,
        0,
    );
}

#[test]
fn r1_spl_all() {
    check(
        &["disable_functions=asort,uksort,natcasesort"],
        r###"foreach(["ArrayObject","ArrayIterator"] as $c){$o=new $c([3,1,2]);foreach(["asort","ksort","natsort","natcasesort"] as $m){try{$o->$m();echo "$c::$m ok\n";}catch(Error $e){echo $e->getMessage(),"\n";}}foreach(["uasort","uksort"] as $m){try{$o->$m(fn($a,$b)=>$a<=>$b);echo "$c::$m ok\n";}catch(Error $e){echo $e->getMessage(),"\n";}}}
class My extends ArrayObject{}
try{(new My([2,1]))->asort();}catch(Error $e){echo $e->getMessage(),"\n";}"###,
        r###"Cannot call method asort when function asort is disabled
ArrayObject::ksort ok
ArrayObject::natsort ok
Cannot call method natcasesort when function natcasesort is disabled
ArrayObject::uasort ok
Cannot call method uksort when function uksort is disabled
Cannot call method asort when function asort is disabled
ArrayIterator::ksort ok
ArrayIterator::natsort ok
Cannot call method natcasesort when function natcasesort is disabled
ArrayIterator::uasort ok
Cannot call method uksort when function uksort is disabled
Cannot call method asort when function asort is disabled"###,
        0,
    );
}

#[test]
fn r1_uncaught() {
    check(
        &["disable_functions=phpinfo"],
        r###"echo "a\n";
phpinfo();
echo "b\n";"###,
        r###"a

Fatal error: Uncaught Error: Call to undefined function phpinfo() in Command line code:2
Stack trace:
#0 {main}
  thrown in Command line code on line 2"###,
        255,
    );
}

#[test]
fn r1_zt_69315() {
    check(
        &["disable_functions=strlen,defined,call_user_func,constant,is_string"],
        r###"var_dump(function_exists("strlen"));
var_dump(is_callable("strlen"));
try {
    var_dump(strlen("xxx"));
} catch (Error $e) {
    echo $e->getMessage(), "\n";
}
try {
    var_dump(defined("PHP_VERSION"));
} catch (Error $e) {
    echo $e->getMessage(), "\n";
}
try {
    var_dump(constant("PHP_VERSION"));
} catch (Error $e) {
    echo $e->getMessage(), "\n";
}
try {
    var_dump(call_user_func("strlen"));
} catch (Error $e) {
    echo $e->getMessage(), "\n";
}
try {
    var_dump(is_string("xxx"));
} catch (Error $e) {
    echo $e->getMessage(), "\n";
}
try {
    var_dump(is_string());
} catch (Error $e) {
    echo $e->getMessage(), "\n";
}"###,
        r###"bool(false)
bool(false)
Call to undefined function strlen()
Call to undefined function defined()
Call to undefined function constant()
Call to undefined function call_user_func()
Call to undefined function is_string()
Call to undefined function is_string()"###,
        0,
    );
}

#[test]
fn r2_fiber_inside() {
    check(
        &[],
        r###"function show($t){foreach($t as $i=>$f){echo "#$i ",$f["class"]??"",$f["type"]??"",$f["function"]," line=",$f["line"]??"-"," file=",isset($f["file"])?basename($f["file"]):"-"," args=",count($f["args"]??[]),isset($f["object"])?" obj=".get_class($f["object"]):"","\n";}echo "--\n";}
$f=new Fiber(function(){$r=new ReflectionFiber(Fiber::getCurrent());show($r->getTrace());var_dump($r->getExecutingLine());Fiber::suspend();});$f->start();echo "done\n";"###,
        r###"#0 ReflectionFiber->getTrace line=2 file=Command line code args=0 obj=ReflectionFiber
#1 {closure:Command line code:2} line=- file=- args=0
--
int(2)
done"###,
        0,
    );
}

#[test]
fn r2_fiber_nested() {
    check(
        &[],
        r###"function show($t){foreach($t as $i=>$f){echo "#$i ",$f["class"]??"",$f["type"]??"",$f["function"]," line=",$f["line"]??"-"," file=",isset($f["file"])?basename($f["file"]):"-"," args=",count($f["args"]??[]),isset($f["object"])?" obj=".get_class($f["object"]):"","\n";}echo "--\n";}
function f(){Fiber::suspend();}
function g(){(new Fiber(function(){global $f;show((new ReflectionFiber($f))->getTrace());}))->start();}
$f=new Fiber(function(){f();g();});$f->start();$f->resume();"###,
        r###"#0 Fiber->start line=3 file=Command line code args=0 obj=Fiber
#1 g line=4 file=Command line code args=0
#2 {closure:Command line code:4} line=- file=- args=0
--"###,
        0,
    );
}

#[test]
fn r2_fiber_states() {
    check(
        &[],
        r###"function show($t){foreach($t as $i=>$f){echo "#$i ",$f["class"]??"",$f["type"]??"",$f["function"]," line=",$f["line"]??"-"," file=",isset($f["file"])?basename($f["file"]):"-"," args=",count($f["args"]??[]),isset($f["object"])?" obj=".get_class($f["object"]):"","\n";}echo "--\n";}
function sus(){Fiber::suspend(1);}
$f=new Fiber(function($a){sus();return 2;});$r=new ReflectionFiber($f);
try{$r->getTrace();}catch(Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}
try{var_dump($r->getExecutingLine());}catch(Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}
$f->start("arg");show($r->getTrace());show($r->getTrace(DEBUG_BACKTRACE_IGNORE_ARGS));var_dump($r->getExecutingLine(),basename($r->getExecutingFile()));
$f->resume();try{show($r->getTrace());}catch(Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}
try{var_dump($r->getExecutingLine());}catch(Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}"###,
        r###"Error: Cannot fetch information from a fiber that has not been started or is terminated
Error: Cannot fetch information from a fiber that has not been started or is terminated
#0 Fiber::suspend line=2 file=Command line code args=1
#1 sus line=3 file=Command line code args=0
#2 {closure:Command line code:3} line=- file=- args=1
--
#0 Fiber::suspend line=2 file=Command line code args=0
#1 sus line=3 file=Command line code args=0
#2 {closure:Command line code:3} line=- file=- args=0
--
int(2)
string(17) "Command line code"
Error: Cannot fetch information from a fiber that has not been started or is terminated
Error: Cannot fetch information from a fiber that has not been started or is terminated"###,
        0,
    );
}

#[test]
fn r2_gen_args_opts() {
    check(
        &[],
        r###"function show($t){foreach($t as $i=>$f){echo "#$i ",$f["class"]??"",$f["type"]??"",$f["function"]," line=",$f["line"]??"-"," file=",isset($f["file"])?basename($f["file"]):"-"," args=",count($f["args"]??[]),isset($f["object"])?" obj=".get_class($f["object"]):"","\n";}echo "--\n";}
class K{function m($a,$b){yield $a;yield $b;}}
$g=(new K)->m(1,"x");$g->current();$r=new ReflectionGenerator($g);
show($r->getTrace());show($r->getTrace(DEBUG_BACKTRACE_PROVIDE_OBJECT));show($r->getTrace(DEBUG_BACKTRACE_IGNORE_ARGS));
var_dump($r->getExecutingLine(),basename($r->getExecutingFile()),get_class($r->getThis()),$r->getFunction()->getName());"###,
        r###"#0 K->m line=- file=- args=2 obj=K
--
#0 K->m line=- file=- args=2 obj=K
--
#0 K->m line=- file=- args=0
--
int(2)
string(17) "Command line code"
string(1) "K"
string(1) "m""###,
        0,
    );
}

#[test]
fn r2_gen_function_kinds() {
    check(
        &[],
        r###"function foo(){yield;}
class C{function m(){yield;} static function s(){yield;}}
$gs=[foo(),(new C)->m(),C::s(),(function(){yield;})(),(static fn()=>yield)(),(new class{function a(){yield from foo();}})->a()];
foreach($gs as $g){$f=(new ReflectionGenerator($g))->getFunction();echo get_class($f)," ",preg_replace("~:.*:~",":F:",$f->getName()),"\n";foreach($g as $_);$f=(new ReflectionGenerator($g))->getFunction();echo " after: ",get_class($f),"\n";}"###,
        r###"ReflectionFunction foo
 after: ReflectionFunction
ReflectionMethod m
 after: ReflectionMethod
ReflectionMethod s
 after: ReflectionMethod
ReflectionFunction {closure:F:3}
 after: ReflectionFunction
ReflectionFunction {closure:F:3}
 after: ReflectionFunction
ReflectionMethod a
 after: ReflectionMethod"###,
        0,
    );
}

#[test]
fn r2_gen_levels() {
    check(
        &[],
        r###"function show($t){foreach($t as $i=>$f){echo "#$i ",$f["class"]??"",$f["type"]??"",$f["function"]," line=",$f["line"]??"-"," file=",isset($f["file"])?basename($f["file"]):"-"," args=",count($f["args"]??[]),isset($f["object"])?" obj=".get_class($f["object"]):"","\n";}echo "--\n";}
function foo(){yield 1;yield 2;}
function bar(){yield from foo();}
function baz(){yield from bar();}
$g=baz();$r=new ReflectionGenerator($g);
show($r->getTrace());
$g->valid();show($r->getTrace());
$g->next();show($r->getTrace());
$g->next();try{show($r->getTrace());}catch(Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}"###,
        r###"#0 baz line=- file=- args=0
--
#0 foo line=3 file=Command line code args=0
#1 bar line=4 file=Command line code args=0
#2 baz line=- file=- args=0
--
#0 foo line=3 file=Command line code args=0
#1 bar line=4 file=Command line code args=0
#2 baz line=- file=- args=0
--
ReflectionException: Cannot fetch information from a closed Generator"###,
        0,
    );
}

#[test]
fn r2_neg_debug_backtrace() {
    check(
        &[],
        r###"function show($t){foreach($t as $i=>$f){echo "#$i ",$f["class"]??"",$f["type"]??"",$f["function"]," line=",$f["line"]??"-"," file=",isset($f["file"])?basename($f["file"]):"-"," args=",count($f["args"]??[]),isset($f["object"])?" obj=".get_class($f["object"]):"","\n";}echo "--\n";}
function a($x){show(debug_backtrace());}
function b(){a(1);}
b();
$g=(function(){yield 1;show(debug_backtrace());yield 2;})();foreach($g as $v);
$f=new Fiber(function(){show(debug_backtrace());});$f->start();"###,
        r###"#0 a line=3 file=Command line code args=1
#1 b line=4 file=Command line code args=0
--
#0 {closure:Command line code:5} line=5 file=Command line code args=0
--
#0 {closure:Command line code:6} line=- file=- args=0
#1 Fiber->start line=6 file=Command line code args=0 obj=Fiber
--"###,
        0,
    );
}

#[test]
fn r2_zt_reflectionfiber_backtrace() {
    check(
        &[],
        r###"function suspend_fiber(): void {
    Fiber::suspend();
}

class Test
{
    public function __invoke(string $arg): void
    {
        suspend_fiber();
    }
}

$fiber = new Fiber(new Test);

$fiber->start('test');

$reflection = new ReflectionFiber($fiber);

var_dump($reflection->getTrace(DEBUG_BACKTRACE_PROVIDE_OBJECT));"###,
        r###"array(3) {
  [0]=>
  array(6) {
    ["file"]=>
    string(17) "Command line code"
    ["line"]=>
    int(2)
    ["function"]=>
    string(7) "suspend"
    ["class"]=>
    string(5) "Fiber"
    ["type"]=>
    string(2) "::"
    ["args"]=>
    array(0) {
    }
  }
  [1]=>
  array(4) {
    ["file"]=>
    string(17) "Command line code"
    ["line"]=>
    int(9)
    ["function"]=>
    string(13) "suspend_fiber"
    ["args"]=>
    array(0) {
    }
  }
  [2]=>
  array(5) {
    ["function"]=>
    string(8) "__invoke"
    ["class"]=>
    string(4) "Test"
    ["object"]=>
    object(Test)#2 (0) {
    }
    ["type"]=>
    string(2) "->"
    ["args"]=>
    array(1) {
      [0]=>
      string(4) "test"
    }
  }
}"###,
        0,
    );
}

#[test]
fn r2_zt_reflectionfiber_bug_gh11121_1() {
    check(
        &[],
        r###"function f() {
    Fiber::suspend();
}

function g() {
    (new Fiber(function() {
        global $f;
        var_dump((new ReflectionFiber($f))->getTrace());
    }))->start();
}

$f = new Fiber(function() { f(); max(...[1,2,3,4,5,6,7,8,9,10,11,12]); g(); });
$f->start();
$f->resume();"###,
        r###"array(3) {
  [0]=>
  array(7) {
    ["file"]=>
    string(17) "Command line code"
    ["line"]=>
    int(9)
    ["function"]=>
    string(5) "start"
    ["class"]=>
    string(5) "Fiber"
    ["object"]=>
    object(Fiber)#3 (0) {
    }
    ["type"]=>
    string(2) "->"
    ["args"]=>
    array(0) {
    }
  }
  [1]=>
  array(4) {
    ["file"]=>
    string(17) "Command line code"
    ["line"]=>
    int(12)
    ["function"]=>
    string(1) "g"
    ["args"]=>
    array(0) {
    }
  }
  [2]=>
  array(2) {
    ["function"]=>
    string(30) "{closure:Command line code:12}"
    ["args"]=>
    array(0) {
    }
  }
}"###,
        0,
    );
}

#[test]
fn r2_zt_reflectionfiber_bug_gh11121_2() {
    check(
        &[],
        r###"function f() {
    Fiber::suspend();
}

function g() {
    (new Fiber(function() {
        global $f;
        var_dump((new ReflectionFiber($f))->getTrace());
    }))->start();
}

$f = new Fiber(function() { f(); g(); });
$f->start();
$f->resume();"###,
        r###"array(3) {
  [0]=>
  array(7) {
    ["file"]=>
    string(17) "Command line code"
    ["line"]=>
    int(9)
    ["function"]=>
    string(5) "start"
    ["class"]=>
    string(5) "Fiber"
    ["object"]=>
    object(Fiber)#3 (0) {
    }
    ["type"]=>
    string(2) "->"
    ["args"]=>
    array(0) {
    }
  }
  [1]=>
  array(4) {
    ["file"]=>
    string(17) "Command line code"
    ["line"]=>
    int(12)
    ["function"]=>
    string(1) "g"
    ["args"]=>
    array(0) {
    }
  }
  [2]=>
  array(2) {
    ["function"]=>
    string(30) "{closure:Command line code:12}"
    ["args"]=>
    array(0) {
    }
  }
}"###,
        0,
    );
}

#[test]
fn r2_zt_reflectiongenerator_after_termination() {
    check(
        &[],
        r###"function foo() {
    yield;
}

$gens = [
    (new class() {
        function a() {
            yield from foo();
        }
    })->a(),
    (function() {
        yield;
    })(),
    foo(),
];

foreach ($gens as $gen) {
    foreach ($gen as $dummy);

    $ref = new ReflectionGenerator($gen);
    echo $ref->getFunction()->getName(), PHP_EOL;
}"###,
        r###"a
{closure:Command line code:11}
foo"###,
        0,
    );
}

#[test]
fn r2_zt_reflectiongenerator_getfunction() {
    check(
        &[],
        r###"function foo() {
    yield;
}

$gens = [
    (new class() {
        function a() {
            yield from foo();
        }
    })->a(),
    (function() {
        yield;
    })(),
    foo(),
];

foreach ($gens as $gen) {
    $ref = new ReflectionGenerator($gen);

    echo "Before: ", $ref->getFunction()->getName(), PHP_EOL;

    foreach ($gen as $dummy) {
        echo "Inside: ", $ref->getFunction()->getName(), PHP_EOL;
    }

    echo "After: ", $ref->getFunction()->getName(), PHP_EOL;
}"###,
        r###"Before: a
Inside: a
After: a
Before: {closure:Command line code:11}
Inside: {closure:Command line code:11}
After: {closure:Command line code:11}
Before: foo
Inside: foo
After: foo"###,
        0,
    );
}

#[test]
fn r2_zt_reflectiongenerator_gettrace() {
    check(
        &[],
        r###"function foo() {
    yield 1;
    yield 2;
}

function bar()
{
    yield from foo();
}

function baz()
{
    yield from bar();
}

$gen = baz();
$gen->valid();

var_dump((new ReflectionGenerator($gen))->getTrace());"###,
        r###"array(3) {
  [0]=>
  array(4) {
    ["file"]=>
    string(17) "Command line code"
    ["line"]=>
    int(8)
    ["function"]=>
    string(3) "foo"
    ["args"]=>
    array(0) {
    }
  }
  [1]=>
  array(4) {
    ["file"]=>
    string(17) "Command line code"
    ["line"]=>
    int(13)
    ["function"]=>
    string(3) "bar"
    ["args"]=>
    array(0) {
    }
  }
  [2]=>
  array(2) {
    ["function"]=>
    string(3) "baz"
    ["args"]=>
    array(0) {
    }
  }
}"###,
        0,
    );
}

#[test]
fn r3_judged_return() {
    check(
        &[],
        r###"set_error_handler(function($n,$s,$f,$l){ echo "ERR[$s]@$l\n"; return true; });
class A { static function foo(){ return 1; }
 static function r($m): ?callable { if($m==1){ try { return 'self::foo'; } finally { if($m==1) return null; } } return ['self','foo']; } }
var_dump(A::r(1)); var_dump(A::r(2)); var_dump(A::r(2));"###,
        r###"ERR[Use of "self" in callables is deprecated]@3
NULL
ERR[Use of "self" in callables is deprecated]@3
array(2) {
  [0]=>
  string(4) "self"
  [1]=>
  string(3) "foo"
}
ERR[Use of "self" in callables is deprecated]@3
array(2) {
  [0]=>
  string(4) "self"
  [1]=>
  string(3) "foo"
}"###,
        0,
    );
}

#[test]
fn r3_judged_throw() {
    check(
        &[],
        r###"set_error_handler(function($n,$s,$f,$l){ echo "ERR[$s]@$l\n"; return true; });
class B { static function foo(){ return 1; }
 static function r($m): ?callable { if($m==1){ try { return 'self::foo'; } finally { throw new Exception('f'); } } return 'self::foo'; } }
try { B::r(1); } catch(Exception $e){ echo "caught\n"; } var_dump(B::r(2));"###,
        r###"ERR[Use of "self" in callables is deprecated]@3
caught
ERR[Use of "self" in callables is deprecated]@3
string(9) "self::foo""###,
        0,
    );
}

#[test]
fn r3_throw_forms() {
    check(
        &[],
        r###"set_error_handler(function($_,$m){throw new Exception($m);});
class P{static function ok(){echo "ran\n";}}
class T extends P{function t(){foreach([fn()=>call_user_func("self::ok"),fn()=>call_user_func_array("parent::ok",[]),fn()=>array_map("static::ok",[1]),fn()=>is_callable("self::ok"),fn()=>$this->h("parent::ok"),fn()=>usort($a,"self::ok"),fn()=>Closure::fromCallable("self::ok")] as $i=>$f){try{var_dump($f());}catch(Throwable $e){echo $i,": ";for($x=$e;$x;$x=$x->getPrevious())echo get_class($x),"[",$x->getMessage(),"] ";echo "\n";}}} function h(callable $c){return 1;}}
(new T)->t();"###,
        r###"0: TypeError[call_user_func(): Argument #1 ($callback) must be a valid callback, (null)] Exception[Use of "self" in callables is deprecated] 
1: TypeError[call_user_func_array(): Argument #1 ($callback) must be a valid callback, (null)] Exception[Use of "parent" in callables is deprecated] 
2: Exception[Use of "static" in callables is deprecated] 
3: Exception[Use of "self" in callables is deprecated] 
4: Exception[Use of "parent" in callables is deprecated] 
5: TypeError[usort(): Argument #1 ($array) must be of type array, null given] 
6: TypeError[Failed to create closure from callable] Exception[Use of "self" in callables is deprecated]"###,
        0,
    );
}

#[test]
fn r3_throw_static() {
    check(
        &[],
        r###"set_error_handler(function($_,$m){throw new Exception($m);});
class T{static function test(){try{call_user_func("static::ok");}catch(Throwable $e){do{echo get_class($e),": ",$e->getMessage(),"\n";}while($e=$e->getPrevious());}} static function ok(){echo "ran\n";}}
T::test();"###,
        r###"TypeError: call_user_func(): Argument #1 ($callback) must be a valid callback, (null)
Exception: Use of "static" in callables is deprecated"###,
        0,
    );
}

#[test]
fn r3_type_hint() {
    check(
        &[],
        r###"class A{function foo(){}}
class B extends A{function t(){foreach(["self::foo","parent::foo",["static","foo"],["B","parent::foo"],[$this,"self::foo"],[$this,"A::foo"],"B::foo"] as $c){$this->h($c);echo "ok\n";}} function h(callable $c){}}
(new B)->t();"###,
        r###"Deprecated: Use of "self" in callables is deprecated in Command line code on line 2
ok

Deprecated: Use of "parent" in callables is deprecated in Command line code on line 2
ok

Deprecated: Use of "static" in callables is deprecated in Command line code on line 2
ok

Deprecated: Callables of the form ["B", "parent::foo"] are deprecated in Command line code on line 2
ok

Deprecated: Callables of the form ["B", "self::foo"] are deprecated in Command line code on line 2
ok

Deprecated: Callables of the form ["B", "A::foo"] are deprecated in Command line code on line 2
ok
ok"###,
        0,
    );
}

#[test]
fn r3_zt_gh_21699_parent() {
    check(
        &[],
        r###"set_error_handler(function () {
    throw new Exception;
});
class Base {
    public static function __callStatic($name, $args)
    {
    }
}
class Child extends Base {
    public function test()
    {
        call_user_func('parent::missing');
    }
}
(new Child)->test();"###,
        r###"Fatal error: Uncaught Exception in Command line code:2
Stack trace:
#0 Command line code(12): {closure:Command line code:1}(8192, 'Use of "parent"...', 'Command line co...', 12)
#1 Command line code(15): Child->test()
#2 {main}

Next TypeError: call_user_func(): Argument #1 ($callback) must be a valid callback, (null) in Command line code:12
Stack trace:
#0 Command line code(15): Child->test()
#1 {main}
  thrown in Command line code on line 12"###,
        255,
    );
}

#[test]
fn r3_zt_gh_21699_static() {
    check(
        &[],
        r###"set_error_handler(function () {
    throw new Exception;
});
class bar {
    public static function __callstatic($fusion, $b)
    {
    }
    public function test()
    {
        call_user_func('static::y');
    }
}
$x = new bar;
$x->test();"###,
        r###"Fatal error: Uncaught Exception in Command line code:2
Stack trace:
#0 Command line code(10): {closure:Command line code:1}(8192, 'Use of "static"...', 'Command line co...', 10)
#1 Command line code(14): bar->test()
#2 {main}

Next TypeError: call_user_func(): Argument #1 ($callback) must be a valid callback, (null) in Command line code:10
Stack trace:
#0 Command line code(14): bar->test()
#1 {main}
  thrown in Command line code on line 10"###,
        255,
    );
}

#[test]
fn r3_zt_gh_21699() {
    check(
        &[],
        r###"set_error_handler(function () {
    throw new Exception;
});
class bar {
    public static function __callstatic($fusion, $b)
    {
    }
    public function test()
    {
        call_user_func('self::y');
    }
}
$x = new bar;
$x->test();"###,
        r###"Fatal error: Uncaught Exception in Command line code:2
Stack trace:
#0 Command line code(10): {closure:Command line code:1}(8192, 'Use of "self" i...', 'Command line co...', 10)
#1 Command line code(14): bar->test()
#2 {main}

Next TypeError: call_user_func(): Argument #1 ($callback) must be a valid callback, (null) in Command line code:10
Stack trace:
#0 Command line code(14): bar->test()
#1 {main}
  thrown in Command line code on line 10"###,
        255,
    );
}

#[test]
fn r3_zt_gh16799() {
    check(
        &[],
        r###"set_error_handler(function($_, $m) { throw new Exception($m); });
class Test {
    static function test() {
        call_user_func("static::ok");
    }
    static function ok() {
    }
}
Test::test();"###,
        r###"Fatal error: Uncaught Exception: Use of "static" in callables is deprecated in Command line code:1
Stack trace:
#0 Command line code(4): {closure:Command line code:1}(8192, 'Use of "static"...', 'Command line co...', 4)
#1 Command line code(9): Test::test()
#2 {main}

Next TypeError: call_user_func(): Argument #1 ($callback) must be a valid callback, (null) in Command line code:4
Stack trace:
#0 Command line code(9): Test::test()
#1 {main}
  thrown in Command line code on line 4"###,
        255,
    );
}
