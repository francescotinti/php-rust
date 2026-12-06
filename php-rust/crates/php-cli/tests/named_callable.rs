//! S-195 (04/12): string keys are named arguments through `call_user_func_array` and through a spread on a
//! dynamic call, on every callable shape; the pins dropped the keys and bound by position. A named call whose
//! missing arguments are all trailing reports "Too few arguments", a hole reports "not passed". A function or
//! method carrying `#[\Deprecated]` raises E_USER_DEPRECATED at the caller's line. Found by the eighth pre-pin
//! review of S-195. Expected output = the oracle's (php 8.5.7 CLI), same script.
use std::process::{Command, Stdio};

#[test]
fn string_keys_are_named_arguments_through_a_callable() {
    let script = r##"declare(strict_types=1); function f(float|string $a, float|string $b = 'b') { return var_export($a, true) . '/' . var_export($b, true); } function v($a, ...$r) { return json_encode([$a, $r]); } function g2($a, $b) { return 1; } class C { function m($a, $b = 2) { return "m:$a:$b"; } static function s($a, $b = 2) { return "s:$a:$b"; } function __invoke($a, $b = 2) { return "i:$a:$b"; } function __call($n, $x) { return $n . json_encode($x); } } function t($f) { try { echo $f(), PHP_EOL; } catch (Throwable $e) { echo get_class($e), ': ', preg_replace('/ in .* on line \d+/', '', $e->getMessage()), PHP_EOL; } } t(fn() => call_user_func_array('f', ['b' => 5, 'a' => 6])); t(fn() => call_user_func_array('f', [5, 'x' => 1])); t(fn() => call_user_func_array('f', [5, 'a' => 6])); t(fn() => call_user_func_array('f', ['b' => 5])); t(fn() => call_user_func_array('f', ['a' => 1, 2])); t(fn() => call_user_func_array('v', [1, 2, 'k' => 3])); t(fn() => call_user_func_array([new C, 'm'], ['b' => 5, 'a' => 6])); t(fn() => call_user_func_array('C::s', ['b' => 5, 'a' => 6])); t(fn() => call_user_func_array(new C, ['b' => 5, 'a' => 6])); t(fn() => call_user_func_array([new C, 'nope'], [1, 'k' => 2])); t(fn() => call_user_func_array(fn($a, $b) => "c:$a:$b", ['b' => 5, 'a' => 6])); t(function() { $g = 'f'; return $g(...['b' => 5, 'a' => 6]); }); t(function() { $g = f(...); return $g(...['b' => 5, 'a' => 6]); }); t(function() { $g = fn($a, $b) => "c:$a:$b"; return $g(...['b' => 5, 'a' => 6]); }); t(fn() => call_user_func_array('str_replace', ['subject' => 'abc', 'search' => 'b', 'replace' => 'X'])); t(fn() => g2(a: 5)); t(fn() => g2(b: 5)); t(fn() => call_user_func_array('g2', ['a' => 5]));"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"6.0/5.0
Error: Unknown named parameter $x
Error: Named parameter $a overwrites previous argument
ArgumentCountError: f(): Argument #1 ($a) not passed
Error: Cannot use positional argument after named argument
[1,{"0":2,"k":3}]
m:6:5
s:6:5
i:6:5
nope{"0":1,"k":2}
c:6:5
6.0/5.0
6.0/5.0
c:6:5
aXc
ArgumentCountError: Too few arguments to function g2(), 1 passed and exactly 2 expected
ArgumentCountError: g2(): Argument #1 ($a) not passed
ArgumentCountError: Too few arguments to function g2(), 1 passed and exactly 2 expected"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn a_deprecated_function_warns_at_the_call_line() {
    let script = r##"#[\Deprecated('old', since: '1.2')] function fd($a) { return $a; }
class K { #[\Deprecated] function m() { return 1; } #[\Deprecated(since: '3')] static function s() { return 2; } }
set_error_handler(function($n, $s, $f, $l) { echo "$n:$s@$l", PHP_EOL; return true; });
fd(1);
$f = 'fd'; $f(1);
call_user_func('fd', 1);
array_map('fd', [1]);
(new K)->m();
K::s();
$c = fd(...); $c(1);
echo 'end';"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"16384:Function fd() is deprecated since 1.2, old@4
16384:Function fd() is deprecated since 1.2, old@5
16384:Function fd() is deprecated since 1.2, old@6
16384:Function fd() is deprecated since 1.2, old@7
16384:Method K::m() is deprecated@8
16384:Method K::s() is deprecated since 3@9
16384:Function fd() is deprecated since 1.2, old@10
end"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// The four roots of the ninth pre-pin review: a positional spread after a named one, the by-reference warning for an
/// argument reached by name, the builtin parameter names, and no hidden function behind `#[\Deprecated]`.
#[test]
fn the_ninth_review_roots_stay_cured() {
    let script = r##"function f($a, $b = 2, $c = 3) { return "f:$a:$b:$c"; } function r1(&$a) { $a .= '!'; return $a; } interface II {} trait TT {} #[\Deprecated] function old() { return __FUNCTION__; }
set_error_handler(function($n, $s) { echo "[$n $s]"; return true; });
function t($f) { try { echo json_encode($f()), PHP_EOL; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), PHP_EOL; } }
t(function() { $g = 'f'; return $g(...['a' => 1], ...[2]); });
t(function() { $g = 'f'; return $g(...['b' => 1], ...[7]); });
t(fn() => f(...['a' => 1], ...[2]));
t(fn() => f(...['a' => 1, 0 => 2]));
t(function() { $x = 'q'; return [call_user_func_array('r1', ['a' => $x]), $x]; });
t(function() { $x = 'q'; return [call_user_func_array('r1', ['a' => &$x]), $x]; });
t(fn() => call_user_func_array('interface_exists', ['interface' => 'II']));
t(fn() => call_user_func_array('trait_exists', ['trait' => 'TT']));
t(fn() => [function_exists('__phpr_deprecated'), is_callable('__phpr_deprecated')]);
t(fn() => __phpr_deprecated([]));
t(fn() => old());"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##""f:1:2:3"
ArgumentCountError: f(): Argument #1 ($a) not passed
"f:1:2:3"
Error: Cannot use positional argument after named argument during unpacking
[2 r1(): Argument #1 ($a) must be passed by reference, value given]["q!","q"]
["q!","q!"]
true
true
[false,false]
Error: Call to undefined function __phpr_deprecated()
[16384 Function old() is deprecated]"old""##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// The three roots of the tenth pre-pin review: a reference element never aliases a by-value parameter, a generator
/// reports a missing argument at the call, a prelude function that lacks a name gets the values in array order.
#[test]
fn the_tenth_review_roots_stay_cured() {
    let script = r##"// by-value parameter aliased to the caller's variable when the args array carries a string key and a reference element
function f($a, $b = 2) { $a = 99; return "f"; }
$x = 1; call_user_func_array('f', ['a' => &$x]); echo "#1 ", $x, "\n";           // oracle/s192: 1
$y = 1; call_user_func_array('f', [&$y, 'b' => 5]); echo "#2 ", $y, "\n";         // oracle/s192: 1
$d = ['a' => 'T']; foreach ($d as &$v) {} unset($v);
call_user_func_array('f', $d); echo "#3 ", $d['a'], "\n";                         // oracle/s192: T
function v($a, ...$r) { $r['k'] = 0; return 1; }
$z = 5; call_user_func_array('v', [1, 'k' => &$z]); echo "#4 ", $z, "\n";         // oracle/s192: 5
// a generator called by name with a missing trailing required parameter: the ArgumentCountError is no longer raised at the call
function g($a, $b) { yield $a; }
try { $gen = g(a: 1); echo "#1 no error at call\n"; } catch (ArgumentCountError $e) { echo "#1 ArgumentCountError at call\n"; }
class Q { function gen($a, $b) { yield 1; } }
try { $gen = (new Q)->gen(a: 1); echo "#2 no error at call\n"; } catch (ArgumentCountError $e) { echo "#2 ArgumentCountError at call\n"; }
// builtins implemented in the PHP prelude with parameter names that differ from PHP's: named keys now raise
function t($f){static $n=0;echo "#",++$n," ";try{echo json_encode($f()),"\n";}catch(Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
t(function(){$a=new SplFixedArray(2);call_user_func_array([$a,'offsetSet'],['index'=>0,'value'=>'v']);return call_user_func_array([$a,'offsetGet'],['index'=>0]);});
t(fn()=>call_user_func_array('xml_error_string',['error_code'=>1]));
t(function(){$r=new ReflectionProperty('Exception','message');$e=new Exception('x');call_user_func_array([$r,'setValue'],['objectOrValue'=>$e,'value'=>'y']);return $e->getMessage();});
t(function(){$f='xml_error_string';return $f(...['error_code'=>1]);});"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 1
#2 1
#3 T
#4 5
#1 ArgumentCountError at call
#2 ArgumentCountError at call
#1 "v"
#2 "No memory"
#3 "y"
#4 "No memory""##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// The three roots of the eleventh pre-pin review: a closure over a prelude function binds in array order when it lacks
/// a name, a generator with a trailing gap says "Too few arguments" at the call, a `&...$r` pack reached by name warns.
#[test]
fn the_eleventh_review_roots_stay_cured() {
    let script = r##"function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/ passed in .* on line \d+/','',$e->getMessage()),"\n";}}
// A closure over a prelude function/method (first-class callable, Closure::fromCallable) given PHP's parameter name.
t(function(){$a=SplFixedArray::fromArray([7,8,9]);$f=$a->offsetGet(...);return call_user_func_array($f,['index'=>1]);});
t(function(){$a=SplFixedArray::fromArray([7,8,9]);$f=$a->offsetGet(...);return $f(...['index'=>2]);});
t(function(){$a=SplFixedArray::fromArray([7,8,9]);$f=Closure::fromCallable([$a,'offsetGet']);return call_user_func_array($f,['index'=>1]);});
t(function(){$f=SplFixedArray::fromArray(...);return call_user_func_array($f,['array'=>[1,2],'preserveKeys'=>false])->toArray();});
t(function(){$f=xml_error_string(...);return call_user_func_array($f,['error_code'=>2]);});
t(function(){$f=Closure::fromCallable('xml_error_string');return $f(...['error_code'=>2]);});
// The line number of "passed in" is cut by t(): s192 raised the right text lazily (at the first resume), the candidate raises at the call with another text.
function g2($a,$b){yield $a;}
class G{ function m($a,$b){yield 1;} function __invoke($a,$b){yield 1;} }
t(fn()=>call_user_func_array('g2',['a'=>1])->current());
t(fn()=>call_user_func_array([new G,'m'],['a'=>1])->current());
t(fn()=>call_user_func_array(new G,['a'=>1])->current());
t(function(){$c=function($a,$b){yield 1;};return $c(...['a'=>2])->current();});
t(function(){$c=g2(...);return $c(...['a'=>2])->current();});
// Only the presence of the warning is printed: s192 words it with "($r)", the oracle without.
set_error_handler(function($n,$s){echo "W$n:",(int)str_contains($s,'must be passed by reference')," ";return true;});
function frv($a,&...$r){return count($r);}
class V{ function m(&...$r){return count($r);} static function s($a,&...$r){return count($r);} }
$x=1;
echo "#1 ",call_user_func_array('frv',['a'=>0,'n'=>$x]),"\n";
echo "#2 ",call_user_func_array([new V,'m'],['n'=>$x]),"\n";
echo "#3 ",call_user_func_array(fn(&...$r)=>count($r),['n'=>$x]),"\n";
echo "#4 ",call_user_func_array('V::s',[0,'n'=>$x,'m'=>$x]),"\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 ok 8
#2 ok 9
#3 ok 8
#4 ok [1,2]
#5 ok "Invalid document start"
#6 ok "Invalid document start"
#7 ArgumentCountError: Too few arguments to function g2(), 1 and exactly 2 expected
#8 ArgumentCountError: Too few arguments to function G::m(), 1 and exactly 2 expected
#9 ArgumentCountError: Too few arguments to function G::__invoke(), 1 and exactly 2 expected
#10 ArgumentCountError: Too few arguments to function {closure:{closure:Command line code:15}:15}(), 1 and exactly 2 expected
#11 ArgumentCountError: Too few arguments to function g2(), 1 and exactly 2 expected
#1 W2:1 1
#2 W2:1 1
#3 W2:1 1
#4 W2:1 W2:1 2"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// The two roots of the twelfth pre-pin review: an ArgumentCountError of the binder is raised inside the callee
/// (the function's line, the call in the trace), for a hole and for a generator called with too few arguments.
#[test]
fn the_twelfth_review_roots_stay_cured() {
    let script = r##"function f(int $a, $b = 1) {}
function g($a, $b) { yield; }
try { f("x"); } catch (TypeError $e) { echo $e->getLine(), "/", count($e->getTrace()), "\n"; }
try { f(b: 1); } catch (Error $e) { echo $e->getLine(), "/", count($e->getTrace()), "\n"; }
try { f(); } catch (Error $e) { echo $e->getLine(), "/", count($e->getTrace()), "\n"; }
try { $x = 'f'; $x(...['b' => 1]); } catch (Error $e) { echo $e->getLine(), "/", count($e->getTrace()), "\n"; }
try { g(1); } catch (Error $e) { echo $e->getLine(), "/", count($e->getTrace()), "\n"; }
try { f(z: 1); } catch (Error $e) { echo $e->getLine(), "/", count($e->getTrace()), "\n"; }
try { f(1, a: 1); } catch (Error $e) { echo $e->getLine(), "/", count($e->getTrace()), "\n"; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"1/1
1/1
1/1
1/1
2/1
8/0
9/0"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// The two roots of the thirteenth pre-pin review: a hole speaks before any coercion of the other arguments, and its
/// trace keeps the bound arguments (alive until the exception goes).
#[test]
fn the_thirteenth_review_roots_stay_cured() {
    let script = r##"function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function f(int $a,int $b,int $c=0){return 1;}
t(fn()=>f(c:"x",a:1));
t(fn()=>f(b:"x"));
class S{function __toString(){echo "[ts]";return "s";}}
function g(string $a,$b,string $c=""){return 1;}
function fi(int $a,$b,int $c=0){return 1;}
t(fn()=>g(c:new S,a:"q"));
t(fn()=>fi(c:1.5,a:1));
class Dt{function __construct(public $n){} function __destruct(){echo "[d{$this->n}]";}}
function fd($a,$b,$c=null){return 1;}
t(fn()=>fd(c:new Dt(1),a:new Dt(2)));
echo "A\n";
t(fn()=>fd(new Dt(3)));
echo "B\n";
try{fd(c:new Dt(4),a:1);}catch(Error $e){echo "c1 ";echo strlen($e->getMessage())," ";echo "c2\n";}
echo "C\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 ArgumentCountError: f(): Argument #2 ($b) not passed
#2 ArgumentCountError: f(): Argument #1 ($a) not passed
#3 ArgumentCountError: g(): Argument #2 ($b) not passed
#4 ArgumentCountError: fi(): Argument #2 ($b) not passed
#5 ArgumentCountError: fd(): Argument #2 ($b) not passed
[d2][d1]A
#6 ArgumentCountError: Too few arguments to function fd(), 1 passed in Command line code on line 14 and at least 2 expected
[d3]B
c1 33 c2
C
[d4]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// The root of the fourteenth pre-pin review: a hole on a function of the prelude (it stands for an internal one) is
/// located at the call, with the callee in the trace; and a hole reached through a host function (`call_user_func_array`,
/// reflection) or with a by-reference parameter keeps the callee's line and frame.
#[test]
fn the_fourteenth_review_root_stays_cured() {
    let script = r##"function t(callable $f){static $n=0;$n++;try{$r=$f();echo "#$n ok ",json_encode($r),"\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage()," L",$e->getLine()," T",count($e->getTrace()),"\n";}}
t(fn()=>(new ArrayObject([1]))->offsetSet(value:5));
t(fn()=>(new SplObjectStorage)->attach(info:1));
t(fn()=>(new DateTime('2020-01-01'))->setDate(month:2,day:3));
t(fn()=>hash_file(filename:'x'));
t(function(){$f='hash_init';return $f(...['flags'=>0]);});
function f($a,$b,$c=0){return 1;}
t(fn()=>f(c:1,a:1));
t(fn()=>call_user_func_array('f',['c'=>1,'a'=>1]));
t(fn()=>(new ReflectionFunction('f'))->invokeArgs(['c'=>1,'a'=>1]));
function uf(&$a,$b,$c=0){$a=5;return [$a,$b,$c];}
t(function(){$x=1;return uf(c:1,a:$x);});
t(function(){$x=1;$g='uf';return $g(...['c'=>1,'a'=>&$x]);});
t(function(){$x=1;return uf(a:$x,b:2);});"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 ArgumentCountError: ArrayObject::offsetSet(): Argument #1 ($key) not passed L2 T3
#2 ArgumentCountError: SplObjectStorage::attach(): Argument #1 ($object) not passed L3 T3
#3 ArgumentCountError: DateTime::setDate(): Argument #1 ($year) not passed L4 T3
#4 ArgumentCountError: hash_file(): Argument #1 ($algo) not passed L5 T3
#5 ArgumentCountError: hash_init(): Argument #1 ($algo) not passed L6 T3
#6 ArgumentCountError: f(): Argument #2 ($b) not passed L7 T3
#7 ArgumentCountError: f(): Argument #2 ($b) not passed L7 T3
#8 ArgumentCountError: f(): Argument #2 ($b) not passed L7 T4
#9 ArgumentCountError: uf(): Argument #2 ($b) not passed L11 T3
#10 ArgumentCountError: uf(): Argument #2 ($b) not passed L11 T3
#11 ok [5,2,0]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// S-195, reviewer round 15: a trailing gap parked for a by-reference value is un-parked by a dynamic call WITH the
/// argument checks it skipped; an optional parameter before a required one is required; a positional after a named
/// argument inside one unpacking is refused on every call shape (a later spread stays positional, an array literal legal).
#[test]
fn the_fifteenth_review_roots_stay_cured() {
    let script = r##"error_reporting(E_ALL&~E_DEPRECATED);
function t(callable $f){static $n=0;$n++;try{$r=$f();echo "#$n ok ",json_encode($r),"\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",preg_replace('/ in .*? on line \d+/','',$e->getMessage()),"\n";}}
function r3(int $a,&$b,$c){return [$a,$b,$c];}
t(fn()=>@call_user_func_array('r3',['a'=>'z','b'=>1]));
t(function(){$f='r3';return @$f(...['a'=>'z','b'=>1]);});
t(fn()=>@call_user_func_array('r3',['a'=>1,'b'=>1]));
function o1($a=1,$b){return [$a,$b];}
function o3($a,$b=2,$c){return [$a,$b,$c];}
class O{function m($a=1,$b){return [$a,$b];}}
t(fn()=>o1(a:5));
t(fn()=>o1(5));
t(fn()=>o1(b:5));
t(fn()=>o1(5,6));
t(fn()=>o3(...['a'=>5,'b'=>1]));
t(fn()=>(new O)->m(a:1));
t(fn()=>(new ReflectionFunction('o1'))->getNumberOfRequiredParameters());
class SW{static function s(...$r){return $r;} function m(...$r){return $r;}}
t(fn()=>SW::s(...['x'=>1,2]));
t(fn()=>(new SW)->m(...['x'=>1,2]));
t(function(){$g='SW::s';return $g(...['x'=>1,2]);});
t(fn()=>SW::s(...[1,'x'=>2]));
t(fn()=>SW::s(...['x'=>1],...['y'=>2]));
t(fn()=>[...['x'=>1,2]]);"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 TypeError: r3(): Argument #1 ($a) must be of type int, string given, called
#2 TypeError: r3(): Argument #1 ($a) must be of type int, string given, called
#3 ArgumentCountError: Too few arguments to function r3(), 2 passed and exactly 3 expected
#4 ArgumentCountError: Too few arguments to function o1(), 1 passed and exactly 2 expected
#5 ArgumentCountError: Too few arguments to function o1(), 1 passed and exactly 2 expected
#6 ArgumentCountError: o1(): Argument #1 ($a) not passed
#7 ok [5,6]
#8 ArgumentCountError: Too few arguments to function o3(), 2 passed and exactly 3 expected
#9 ArgumentCountError: Too few arguments to function O::m(), 1 passed and exactly 2 expected
#10 ok 2
#11 Error: Cannot use positional argument after named argument during unpacking
#12 Error: Cannot use positional argument after named argument during unpacking
#13 Error: Cannot use positional argument after named argument during unpacking
#14 ok {"0":1,"x":2}
#15 ok {"x":1,"y":2}
#16 ok {"x":1,"0":2}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 16 (S-195) and the neighbours its own differential fuzz found: the by-reference warning of a named
/// `call_user_func_array` (once per argument, before the binder's errors, also for a by-reference pack); a plain value
/// left on a typed by-reference parameter is checked; `int|float` reads a numeric string as PHP does; "Too few" says
/// exactly / at least by the variadic; a name given twice is "overwrites" on methods, static calls, `new` and the pack;
/// a typed by-reference pack is checked and converted through the reference.
#[test]
fn the_sixteenth_review_roots_stay_cured() {
    let script = r##"function t(callable $f){static $n=0;$n++;$GLOBALS['w']=[];try{$r=$f();echo "#$n ok ",json_encode($r);}catch(\Throwable $e){echo "#$n ",get_class($e),": ",preg_replace('/ in .*? on line \d+/','',$e->getMessage());}echo " [",implode("|",$GLOBALS['w']),"]\n";}
set_error_handler(function($no,$s){$GLOBALS['w'][]=$s;return true;});
function r2($a,&$b){return [$a,$b];}
function rp($a,&...$p){return [$a,$p];}
t(fn()=>call_user_func_array('r2',['a'=>1,'a'=>2,'b'=>3]));
t(fn()=>call_user_func_array('r2',[1,'a'=>2,'b'=>3]));
t(fn()=>call_user_func_array('r2',['a'=>1,'b'=>3,'z'=>4]));
t(fn()=>call_user_func_array('rp',['a'=>1,'z'=>4]));
function ti(int &$x){return $x;}
t(fn()=>call_user_func_array('ti',['x'=>'abc']));
t(fn()=>call_user_func_array('ti',['abc']));
t(fn()=>call_user_func_array('ti',['x'=>'5']));
t(function(){$f='ti';return $f(...['x'=>[]]);});
function iv(int|float $x){return $x;}
t(fn()=>iv('1.5'));
t(fn()=>iv('15'));
t(fn()=>iv('1e2'));
function two($a,$b){return 1;}
function vr($a,...$r){return 1;}
function od($a,$b=1){return 1;}
t(fn()=>call_user_func_array('two',['a'=>1]));
t(fn()=>vr());
t(fn()=>od());
t(fn()=>two(1));
class D{public $v;function __construct($a=1,$b=2,...$r){$this->v=[$a,$b,$r];}static function s($a=1,$b=2){return [$a,$b];}function m($a=1,$b=2,...$r){return [$a,$b,$r];}}
t(fn()=>D::s(a:1,a:2));
t(fn()=>D::s(1,2,b:3,a:4,a:5));
t(fn()=>(new D(a:1,a:2))->v);
t(fn()=>(new D)->m(z:1,z:2));
t(fn()=>(new D)->m(a:1,z:1,y:2));
function ps(string ...$r){return $r;}
function pr(int &...$r){return $r;}
t(fn()=>ps(1,z:2));
t(function(){$a='5';$b='x';return pr($a,$b);});
t(function(){$a='5';$r=pr($a);return [$r,$a];});"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 ok [2,3] [r2(): Argument #2 ($b) must be passed by reference, value given]
#2 Error: Named parameter $a overwrites previous argument []
#3 Error: Unknown named parameter $z [r2(): Argument #2 ($b) must be passed by reference, value given]
#4 ok [1,{"z":4}] [rp(): Argument #2 must be passed by reference, value given]
#5 TypeError: ti(): Argument #1 ($x) must be of type int, string given, called [ti(): Argument #1 ($x) must be passed by reference, value given]
#6 TypeError: ti(): Argument #1 ($x) must be of type int, string given, called [ti(): Argument #1 ($x) must be passed by reference, value given]
#7 ok 5 [ti(): Argument #1 ($x) must be passed by reference, value given]
#8 TypeError: ti(): Argument #1 ($x) must be of type int, array given, called []
#9 ok 1.5 []
#10 ok 15 []
#11 ok 100 []
#12 ArgumentCountError: Too few arguments to function two(), 1 passed and exactly 2 expected []
#13 ArgumentCountError: Too few arguments to function vr(), 0 passed and exactly 1 expected []
#14 ArgumentCountError: Too few arguments to function od(), 0 passed and at least 1 expected []
#15 ArgumentCountError: Too few arguments to function two(), 1 passed and exactly 2 expected []
#16 Error: Named parameter $a overwrites previous argument []
#17 Error: Named parameter $b overwrites previous argument []
#18 Error: Named parameter $a overwrites previous argument []
#19 Error: Named parameter $z overwrites previous argument []
#20 ok [1,2,{"z":1,"y":2}] []
#21 ok {"0":"1","z":"2"} []
#22 TypeError: pr(): Argument #2 must be of type int, string given, called []
#23 ok [[5],5] []"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 17 (S-195): a typed by-reference pack reads a float string as PHP does (it took the lossy integer
/// reading meant for a fixed by-reference parameter), and the missing argument of "Argument #N not passed" is NULL,
/// not an undefined slot, in the error's trace.
#[test]
fn the_seventeenth_review_roots_stay_cured() {
    let script = r##"function p(int|float &...$a){return $a;}
function t($f){static $n=0;$n++;echo "#$n ";echo json_encode($f(),JSON_PRESERVE_ZERO_FRACTION),"\n";}
t(function(){$v='1.5';$r=p($v);return [$r,$v];});
t(function(){$v='4.5';p($v);return $v+1;});
t(function(){$v='1e2';p($v);return $v;});
t(function(){$v='7';p($v);return $v;});
set_error_handler(function($n,$s,$f,$l){throw new ErrorException("Warning: $s",0,$n,$f,$l);});
function f($a,$b){return [$a,$b];}
class K{function m($a,$b){} static function s($a,$b){} function __construct($a=1,$b=2,$c=3){}}
function summ($e){$args=$e->getTrace()[0]['args']??[];$s=0;foreach($args as $v){$s+=(int)$v;}return "sum=$s n=".count($args);}
function probe($f){try{try{$f();return "no error";}catch(Error $e){return summ($e);}}catch(ErrorException $x){return get_class($x).': '.$x->getMessage();}}
t(fn()=>probe(fn()=>f(b:1)));
t(fn()=>probe(fn()=>call_user_func_array('f',['b'=>1])));
t(fn()=>probe(fn()=>call_user_func_array([new K,'m'],['b'=>1])));
t(fn()=>probe(function(){$g='K::s';return $g(...['b'=>1]);}));"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 [[1.5],1.5]
#2 5.5
#3 100.0
#4 7
#5 "sum=1 n=2"
#6 "sum=1 n=2"
#7 "sum=1 n=2"
#8 "sum=1 n=2""##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 18 (S-195): named arguments collected into the variadic pack stay in the trace's args when no
/// positional reaches the pack (and never show in `func_get_args`); found next to it by the differential fuzz: a typed
/// pack behind a missing required parameter is not converted before "Too few arguments".
#[test]
fn the_eighteenth_review_root_stays_cured() {
    let script = r##"function bt(){$f=debug_backtrace()[1];return implode(',',array_map('json_encode',$f['args'])).'|'.count($f['args']);}
function v1(...$r){return bt();}
function v2($a,...$r){return bt();}
function v3(...$r){throw new Exception('e');}
class C{function m(...$r){return bt();} static function s(...$r){return bt();}}
echo "#1 ",v1(...['k'=>1,'j'=>null]),"\n";
echo "#2 ",v1(k:1),"\n";
echo "#3 ",v1(5,k:1),"\n";
echo "#4 ",v2(5,k:1),"\n";
echo "#5 ",v2(a:5,k:1),"\n";
echo "#6 ",call_user_func_array('v1',['k'=>1]),"\n";
echo "#7 ",call_user_func_array('v1',[3,'k'=>1]),"\n";
echo "#8 ",(new C)->m(k:1),"\n";
echo "#9 ",C::s(...['k'=>1]),"\n";
try{v3(k:1,j:2);}catch(Exception $e){echo "#10 ",implode(',',$e->getTrace()[0]['args']),"\n";}
$f='v1';echo "#11 ",$f(...['k'=>1]),"\n";
function v4(...$r){return func_num_args().'|'.count(func_get_args());}
echo "#12 ",v4(k:1),v4(1,k:1),"\n";
set_error_handler(function($n,$s){echo "[$s]";return true;});
function g1($a,int ...$r){return 1;}
function g2(int $a,$b,int ...$r){return 1;}
foreach([fn()=>g1(z:2.5),fn()=>call_user_func_array('g1',['z'=>'1.5']),fn()=>g2(a:1,k:'y'),fn()=>g1(1,z:2.5)] as $i=>$f){try{echo "#g$i ",json_encode($f()),"\n";}catch(Throwable $e){echo "#g$i ",get_class($e),": ",preg_replace('/ in .*? on line \d+/','',$e->getMessage()),"\n";}}"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 1,null|2
#2 1|1
#3 5,1|2
#4 5,1|2
#5 5,1|2
#6 1|1
#7 3,1|2
#8 1|1
#9 1|1
#10 1,2
#11 1|1
#12 0|01|1
#g0 #g0 ArgumentCountError: Too few arguments to function g1(), 0 passed and exactly 1 expected
#g1 #g1 ArgumentCountError: Too few arguments to function g1(), 0 passed and exactly 1 expected
#g2 #g2 ArgumentCountError: Too few arguments to function g2(), 1 passed and exactly 2 expected
#g3 [Implicit conversion from float 2.5 to int loses precision]1"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 19 (S-195): a string key the BODY writes into its variadic pack is not an argument in the trace
/// (only the names the call put there are); next to it, from the differential fuzz: a TypeError of a named pack entry
/// reports Zend's argument number (one past the positional arguments, the same for every name).
#[test]
fn the_nineteenth_review_root_stays_cured() {
    let script = r##"function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function v1(...$r){$r['k']=5;return count(debug_backtrace()[0]['args']);}
function v2($a,...$r){$r=['k'=>5];return json_encode(debug_backtrace()[0]['args']);}
function v3(...$o){$o+=['pad'=>0];try{throw new Exception('e');}catch(Exception $e){return json_encode($e->getTrace()[0]['args']);}}
class M{function m(...$r){$r=['s'=>1];return count(debug_backtrace()[0]['args']);}}
t(fn()=>v1());
t(fn()=>v2(1));
t(fn()=>v3());
t(fn()=>(new M)->m());
t(fn()=>call_user_func_array('v1',[]));
function n1($a,$b,array ...$r){return 1;}
function n2($a,string ...$r){return 1;}
foreach([fn()=>n1(...['y'=>[],'b'=>'5','z'=>'x','a'=>'1.5']),fn()=>call_user_func_array('n2',['z'=>false,'y'=>new ArrayObject([1]),'a'=>'q']),fn()=>n2(1,'s',[],k:'x'),fn()=>n2(1,'s',k:[])] as $i=>$f){try{echo "#n$i ",json_encode($f()),"\n";}catch(Throwable $e){echo "#n$i ",get_class($e),": ",preg_replace('/ in .*? on line \d+/','',$e->getMessage()),"\n";}}"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 ok 0
#2 ok '[1]'
#3 ok '[]'
#4 ok 0
#5 ok 0
#n0 #n0 TypeError: n1(): Argument #3 must be of type array, string given, called
#n1 #n1 TypeError: n2(): Argument #2 must be of type string, ArrayObject given, called
#n2 #n2 TypeError: n2(): Argument #3 must be of type string, array given, called
#n3 #n3 TypeError: n2(): Argument #3 must be of type string, array given, called"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 20 (S-195): a positional that reaches the variadic pack after names stays ahead of them (a callee
/// that forwards its pack was refused), and a named hole on a function whose body is a compile stub is still raised
/// as the hole.
#[test]
fn the_twentieth_review_roots_stay_cured() {
    let script = r##"function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function g(...$r){return count($r);}
function m(...$r){return g(...$r);}
function mc(...$r){return call_user_func_array('g',$r);}
t(function(){$f='m';return $f(...['p'=>2],...[1,2]);});
t(function(){$f='mc';return $f(...['p'=>2],...[1,2]);});
t(function(){$f=function(...$r){return g(...$r);};return $f(...['p'=>2],...[1]);});
t(function(){$f='g';return $f(...['p'=>2],...[1,2]);});
t(function(){$f=function(...$r){return json_encode($r);};return $f(...['p'=>2,'q'=>3],...[1,2]);});
function f1($a,&...$r){return 1;}
function f2(&$x){return 1;}
function m1($a,$b){return f1(...['p'=>2],...[1]);}
function m2($a,$b){return f1(...[1,2]);}
function m3($a,$b){$v=[1];return f2(...$v);}
class K{function m($a,$b,...$r){return f1(...['p'=>2],...$r);} static function s($a,$b){return f1(...[1]);}}
t(fn()=>m1(b:1));
t(fn()=>m2(b:1));
t(fn()=>m3(b:1));
t(fn()=>(new K)->m(b:1));
t(fn()=>(new K)->m(...['b'=>1]));
t(fn()=>K::s(b:1));
t(fn()=>call_user_func_array('m1',['b'=>1]));
t(fn()=>m1(1));
t(fn()=>m1());"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 ok 3
#2 ok 3
#3 ok 2
#4 ok 3
#5 ok "{\"0\":1,\"1\":2,\"p\":2,\"q\":3}"
#6 ArgumentCountError: m1(): Argument #1 ($a) not passed
#7 ArgumentCountError: m2(): Argument #1 ($a) not passed
#8 ArgumentCountError: m3(): Argument #1 ($a) not passed
#9 ArgumentCountError: K::m(): Argument #1 ($a) not passed
#10 ArgumentCountError: K::m(): Argument #1 ($a) not passed
#11 ArgumentCountError: K::s(): Argument #1 ($a) not passed
#12 ArgumentCountError: m1(): Argument #1 ($a) not passed
#13 ArgumentCountError: Too few arguments to function m1(), 1 passed in Command line code on line 23 and exactly 2 expected
#14 ArgumentCountError: Too few arguments to function m1(), 0 passed in Command line code on line 24 and exactly 2 expected"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 21 (S-195): a name given twice across two spreads is refused on method, static and `new` calls too.
#[test]
fn the_twenty_first_review_dup_root_stays_cured() {
    let script = r##"function t(callable $f){static $n=0;++$n;try{$r=$f();echo "#$n ok ",json_encode($r),"\n";}catch(\Throwable $e){$a=$e->getTrace()[0];echo "#$n E ",get_class($e),": ",$e->getMessage(),"\n#$n line ",$e->getLine(),"\n#$n tf ",$a['function'],"\n#$n ta ",json_encode($a['args']??null),"\n";}}
class F{ static function s($a,$b){return [$a,$b];} function m($a,$b){return [$a,$b];} function __construct($a=1,$b=2){} }
class G{ function __construct($a,$b){} }
function f($a,$b){return [$a,$b];}
t(fn()=>F::s(...['b'=>1],...['b'=>2]));
t(fn()=>(new F)->m(...['b'=>1],...['b'=>2]));
t(fn()=>new G(...['b'=>1],...['b'=>2]));
t(fn()=>F::s(...['a'=>1],...['a'=>2]));
t(fn()=>(new F)->m(...['a'=>1],...['a'=>2]));
t(fn()=>new G(...['a'=>1],...['a'=>2]));
t(fn()=>f(...['b'=>1],...['b'=>2]));
t(fn()=>f(...['a'=>1],...['a'=>2]));
t(function(){$f='f';return $f(...['b'=>1],...['b'=>2]);});
t(function(){$f='f';return $f(...['a'=>1],...['a'=>2]);});
t(function(){$f=[new F,'m'];return $f(...['b'=>1],...['b'=>2]);});
t(fn()=>F::s(...['a'=>1,'b'=>1],...['b'=>2]));
t(fn()=>F::s(...['b'=>1]));
t(fn()=>F::s(...['a'=>1]));
t(fn()=>(new F)->m(...['b'=>1]));
t(fn()=>new G(...['b'=>1]));"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 E Error: Named parameter $b overwrites previous argument
#1 line 5
#1 tf {closure:Command line code:5}
#1 ta []
#2 E Error: Named parameter $b overwrites previous argument
#2 line 6
#2 tf {closure:Command line code:6}
#2 ta []
#3 E Error: Named parameter $b overwrites previous argument
#3 line 7
#3 tf {closure:Command line code:7}
#3 ta []
#4 E Error: Named parameter $a overwrites previous argument
#4 line 8
#4 tf {closure:Command line code:8}
#4 ta []
#5 E Error: Named parameter $a overwrites previous argument
#5 line 9
#5 tf {closure:Command line code:9}
#5 ta []
#6 E Error: Named parameter $a overwrites previous argument
#6 line 10
#6 tf {closure:Command line code:10}
#6 ta []
#7 E Error: Named parameter $b overwrites previous argument
#7 line 11
#7 tf {closure:Command line code:11}
#7 ta []
#8 E Error: Named parameter $a overwrites previous argument
#8 line 12
#8 tf {closure:Command line code:12}
#8 ta []
#9 E Error: Named parameter $b overwrites previous argument
#9 line 13
#9 tf {closure:Command line code:13}
#9 ta []
#10 E Error: Named parameter $a overwrites previous argument
#10 line 14
#10 tf {closure:Command line code:14}
#10 ta []
#11 E Error: Named parameter $b overwrites previous argument
#11 line 15
#11 tf {closure:Command line code:15}
#11 ta []
#12 E Error: Named parameter $b overwrites previous argument
#12 line 16
#12 tf {closure:Command line code:16}
#12 ta []
#13 E ArgumentCountError: F::s(): Argument #1 ($a) not passed
#13 line 2
#13 tf s
#13 ta [null,1]
#14 E ArgumentCountError: Too few arguments to function F::s(), 1 passed in Command line code on line 18 and exactly 2 expected
#14 line 2
#14 tf s
#14 ta [1]
#15 E ArgumentCountError: F::m(): Argument #1 ($a) not passed
#15 line 2
#15 tf m
#15 ta [null,1]
#16 E ArgumentCountError: G::__construct(): Argument #1 ($a) not passed
#16 line 3
#16 tf __construct
#16 ta [null,1]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 21 (S-195): a positional of a later spread follows the names of an earlier one on calls that build
/// a run-time argument array (method, static, `new`).
#[test]
fn the_twenty_first_review_order_root_stays_cured() {
    let script = r##"function t(callable $f){static $n=0;++$n;try{$r=$f();foreach($r as $k=>$x)echo "#$n $k ",json_encode($x),"\n";}catch(\Throwable $e){echo "#$n E ",get_class($e),": ",$e->getMessage(),"\n";}}
function o($a,$b,$r){return ['a'=>$a,'b'=>$b,'r'=>$r];}
class F{ function m($a=9,$b=9,...$r){return o($a,$b,$r)+['fna'=>func_num_args(),'fga'=>func_get_args()];}
 static function s($a=9,$b=9,...$r){return o($a,$b,$r)+['fna'=>func_num_args(),'fga'=>func_get_args()];}
 public $o; function __construct($a=9,$b=9,...$r){$this->o=o($a,$b,$r)+['fna'=>func_num_args(),'fga'=>func_get_args()];} }
function f($a=9,$b=9,...$r){return o($a,$b,$r)+['fna'=>func_num_args(),'fga'=>func_get_args()];}
t(fn()=>(new F)->m(...['b'=>4],...[1,'zz'=>2]));
t(fn()=>F::s(...['b'=>4],...[1,'zz'=>2]));
t(fn()=>(new F(...['b'=>4],...[1,'zz'=>2]))->o);
t(function(){$o=new F;$m='m';return $o->$m(...['b'=>4],...[1,'zz'=>2]);});
t(function(){$c='F';return $c::s(...['b'=>4,'zz'=>2],...[1]);});
t(fn()=>(new F)->m(...['b'=>4],...[1]));
t(fn()=>F::s(...['b'=>4],...[1]));
t(function(){$f='f';return $f(...['b'=>4],...[1,'zz'=>2]);});
t(function(){$f=[new F,'m'];return $f(...['b'=>4],...[1,'zz'=>2]);});
t(fn()=>f(...['b'=>4],...[1,'zz'=>2]));"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 a 9
#1 b 4
#1 r {"0":1,"zz":2}
#1 fna 3
#1 fga [9,4,1]
#2 a 9
#2 b 4
#2 r {"0":1,"zz":2}
#2 fna 3
#2 fga [9,4,1]
#3 a 9
#3 b 4
#3 r {"0":1,"zz":2}
#3 fna 3
#3 fga [9,4,1]
#4 a 9
#4 b 4
#4 r {"0":1,"zz":2}
#4 fna 3
#4 fga [9,4,1]
#5 a 9
#5 b 4
#5 r {"0":1,"zz":2}
#5 fna 3
#5 fga [9,4,1]
#6 a 9
#6 b 4
#6 r [1]
#6 fna 3
#6 fga [9,4,1]
#7 a 9
#7 b 4
#7 r [1]
#7 fna 3
#7 fga [9,4,1]
#8 a 9
#8 b 4
#8 r {"0":1,"zz":2}
#8 fna 3
#8 fga [9,4,1]
#9 a 9
#9 b 4
#9 r {"0":1,"zz":2}
#9 fna 3
#9 fga [9,4,1]
#10 a 9
#10 b 4
#10 r {"0":1,"zz":2}
#10 fna 3
#10 fga [9,4,1]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 22 (S-195): a user key that is one NUL byte is a name like any other, not the binder's mark of a
/// positional after names.
#[test]
fn the_twenty_second_review_nul_key_root_stays_cured() {
    let script = r##"set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function f($a=1,$b=2){return [$a,$b];}
function v($a=1,...$r){return [$a,$r];}
class C{public $p; function __construct($a=1,$b=2){$this->p=[$a,$b];} function m($a=1,$b=2){return [$a,$b];} static function s($a=1,$b=2){return [$a,$b];} function v($a=1,...$r){return [$a,$r];} static function sv($a=1,...$r){return [$a,$r];}
 function __invoke($a=1,$b=2){return [$a,$b];}}
class M{function __call($n,$x){return [$n,$x];} static function __callStatic($n,$x){return [$n,$x];}}
$o=new C;$mm='m';$cc='C';$ff='f';$cl=function($a=1,$b=2){return [$a,$b];};$fc=f(...);$M=new M;
t(fn()=>v(...["\0"=>5]));
t(fn()=>$o->v(...["\0"=>5]));
t(fn()=>C::sv(...["\0"=>5]));
t(fn()=>$M->zz(...["\0"=>5]));
t(fn()=>M::zz(...["\0"=>5]));
t(fn()=>v(...[7,"\0"=>5]));
t(fn()=>$o->v(...[7,"\0"=>5]));
t(fn()=>C::sv(...[7,"\0"=>5]));
t(fn()=>$M->zz(...[7,"\0"=>5]));
t(fn()=>M::zz(...[7,"\0"=>5]));
t(fn()=>v(...["b"=>7,"\0"=>5]));
t(fn()=>$o->v(...["b"=>7,"\0"=>5]));
t(fn()=>C::sv(...["b"=>7,"\0"=>5]));
t(fn()=>$M->zz(...["b"=>7,"\0"=>5]));
t(fn()=>M::zz(...["b"=>7,"\0"=>5]));"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 ok [1,{"\u0000":5}]
#2 ok [1,{"\u0000":5}]
#3 ok [1,{"\u0000":5}]
#4 ok ["zz",{"\u0000":5}]
#5 ok ["zz",{"\u0000":5}]
#6 ok [7,{"\u0000":5}]
#7 ok [7,{"\u0000":5}]
#8 ok [7,{"\u0000":5}]
#9 ok ["zz",{"0":7,"\u0000":5}]
#10 ok ["zz",{"0":7,"\u0000":5}]
#11 ok [1,{"b":7,"\u0000":5}]
#12 ok [1,{"b":7,"\u0000":5}]
#13 ok [1,{"b":7,"\u0000":5}]
#14 ok ["zz",{"b":7,"\u0000":5}]
#15 ok ["zz",{"b":7,"\u0000":5}]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 22 (S-195): the order error of an unpacking is raised by the binder, after the names before it
/// (an unknown or overwriting name comes first).
#[test]
fn the_twenty_second_review_order_root_stays_cured() {
    let script = r##"set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function f($a=1,$b=2){return [$a,$b];}
function v($a=1,...$r){return [$a,$r];}
class C{public $p; function __construct($a=1,$b=2){$this->p=[$a,$b];} function m($a=1,$b=2){return [$a,$b];} static function s($a=1,$b=2){return [$a,$b];} function v($a=1,...$r){return [$a,$r];} static function sv($a=1,...$r){return [$a,$r];}
 function __invoke($a=1,$b=2){return [$a,$b];}}
class M{function __call($n,$x){return [$n,$x];} static function __callStatic($n,$x){return [$n,$x];}}
$o=new C;$mm='m';$cc='C';$ff='f';$cl=function($a=1,$b=2){return [$a,$b];};$fc=f(...);$M=new M;
t(fn()=>f(...['zz'=>1,5]));
t(fn()=>$ff(...['zz'=>1,5]));
t(fn()=>$cl(...['zz'=>1,5]));
t(fn()=>$fc(...['zz'=>1,5]));
t(fn()=>$o->m(...['zz'=>1,5]));
t(fn()=>C::s(...['zz'=>1,5]));
t(fn()=>$o->$mm(...['zz'=>1,5]));
t(fn()=>$cc::s(...['zz'=>1,5]));
t(fn()=>(new C(...['zz'=>1,5]))->p);
t(fn()=>(new $cc(...['zz'=>1,5]))->p);
t(fn()=>$o(...['zz'=>1,5]));
t(fn()=>v(...['zz'=>1,5]));
t(fn()=>$o->v(...['zz'=>1,5]));
t(fn()=>C::sv(...['zz'=>1,5]));
t(fn()=>M::zz(...['zz'=>1,5]));
t(fn()=>f(...[3,'a'=>4,5]));
t(fn()=>$ff(...[3,'a'=>4,5]));
t(fn()=>$cl(...[3,'a'=>4,5]));
t(fn()=>$fc(...[3,'a'=>4,5]));
t(fn()=>$o->m(...[3,'a'=>4,5]));
t(fn()=>C::s(...[3,'a'=>4,5]));
t(fn()=>$o->$mm(...[3,'a'=>4,5]));
t(fn()=>$cc::s(...[3,'a'=>4,5]));
t(fn()=>(new C(...[3,'a'=>4,5]))->p);
t(fn()=>(new $cc(...[3,'a'=>4,5]))->p);
t(fn()=>$o(...[3,'a'=>4,5]));
t(fn()=>v(...[3,'a'=>4,5]));
t(fn()=>$o->v(...[3,'a'=>4,5]));
t(fn()=>C::sv(...[3,'a'=>4,5]));
t(fn()=>M::zz(...[3,'a'=>4,5]));
t(fn()=>f(...[3],...['a'=>4,5]));
t(fn()=>$ff(...[3],...['a'=>4,5]));
t(fn()=>$cl(...[3],...['a'=>4,5]));
t(fn()=>$fc(...[3],...['a'=>4,5]));
t(fn()=>$o->m(...[3],...['a'=>4,5]));
t(fn()=>C::s(...[3],...['a'=>4,5]));
t(fn()=>$o->$mm(...[3],...['a'=>4,5]));
t(fn()=>$cc::s(...[3],...['a'=>4,5]));
t(fn()=>(new C(...[3],...['a'=>4,5]))->p);
t(fn()=>(new $cc(...[3],...['a'=>4,5]))->p);
t(fn()=>$o(...[3],...['a'=>4,5]));
t(fn()=>v(...[3],...['a'=>4,5]));
t(fn()=>$o->v(...[3],...['a'=>4,5]));
t(fn()=>C::sv(...[3],...['a'=>4,5]));
t(fn()=>M::zz(...[3],...['a'=>4,5]));
t(fn()=>f(...['b'=>1],...['b'=>4,5]));
t(fn()=>$ff(...['b'=>1],...['b'=>4,5]));
t(fn()=>$cl(...['b'=>1],...['b'=>4,5]));
t(fn()=>$fc(...['b'=>1],...['b'=>4,5]));
t(fn()=>$o->m(...['b'=>1],...['b'=>4,5]));
t(fn()=>C::s(...['b'=>1],...['b'=>4,5]));
t(fn()=>$o->$mm(...['b'=>1],...['b'=>4,5]));
t(fn()=>$cc::s(...['b'=>1],...['b'=>4,5]));
t(fn()=>(new C(...['b'=>1],...['b'=>4,5]))->p);
t(fn()=>(new $cc(...['b'=>1],...['b'=>4,5]))->p);
t(fn()=>$o(...['b'=>1],...['b'=>4,5]));
t(fn()=>v(...['b'=>1],...['b'=>4,5]));
t(fn()=>$o->v(...['b'=>1],...['b'=>4,5]));
t(fn()=>C::sv(...['b'=>1],...['b'=>4,5]));
t(fn()=>M::zz(...['b'=>1],...['b'=>4,5]));"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 Error: Unknown named parameter $zz @9
#2 Error: Unknown named parameter $zz @10
#3 Error: Unknown named parameter $zz @11
#4 Error: Unknown named parameter $zz @12
#5 Error: Unknown named parameter $zz @13
#6 Error: Unknown named parameter $zz @14
#7 Error: Unknown named parameter $zz @15
#8 Error: Unknown named parameter $zz @16
#9 Error: Unknown named parameter $zz @17
#10 Error: Unknown named parameter $zz @18
#11 Error: Unknown named parameter $zz @19
#12 Error: Cannot use positional argument after named argument during unpacking @20
#13 Error: Cannot use positional argument after named argument during unpacking @21
#14 Error: Cannot use positional argument after named argument during unpacking @22
#15 Error: Cannot use positional argument after named argument during unpacking @23
#16 Error: Named parameter $a overwrites previous argument @24
#17 Error: Named parameter $a overwrites previous argument @25
#18 Error: Named parameter $a overwrites previous argument @26
#19 Error: Named parameter $a overwrites previous argument @27
#20 Error: Named parameter $a overwrites previous argument @28
#21 Error: Named parameter $a overwrites previous argument @29
#22 Error: Named parameter $a overwrites previous argument @30
#23 Error: Named parameter $a overwrites previous argument @31
#24 Error: Named parameter $a overwrites previous argument @32
#25 Error: Named parameter $a overwrites previous argument @33
#26 Error: Named parameter $a overwrites previous argument @34
#27 Error: Named parameter $a overwrites previous argument @35
#28 Error: Named parameter $a overwrites previous argument @36
#29 Error: Named parameter $a overwrites previous argument @37
#30 Error: Cannot use positional argument after named argument during unpacking @38
#31 Error: Named parameter $a overwrites previous argument @39
#32 Error: Named parameter $a overwrites previous argument @40
#33 Error: Named parameter $a overwrites previous argument @41
#34 Error: Named parameter $a overwrites previous argument @42
#35 Error: Named parameter $a overwrites previous argument @43
#36 Error: Named parameter $a overwrites previous argument @44
#37 Error: Named parameter $a overwrites previous argument @45
#38 Error: Named parameter $a overwrites previous argument @46
#39 Error: Named parameter $a overwrites previous argument @47
#40 Error: Named parameter $a overwrites previous argument @48
#41 Error: Named parameter $a overwrites previous argument @49
#42 Error: Named parameter $a overwrites previous argument @50
#43 Error: Named parameter $a overwrites previous argument @51
#44 Error: Named parameter $a overwrites previous argument @52
#45 Error: Cannot use positional argument after named argument during unpacking @53
#46 Error: Named parameter $b overwrites previous argument @54
#47 Error: Named parameter $b overwrites previous argument @55
#48 Error: Named parameter $b overwrites previous argument @56
#49 Error: Named parameter $b overwrites previous argument @57
#50 Error: Named parameter $b overwrites previous argument @58
#51 Error: Named parameter $b overwrites previous argument @59
#52 Error: Named parameter $b overwrites previous argument @60
#53 Error: Named parameter $b overwrites previous argument @61
#54 Error: Named parameter $b overwrites previous argument @62
#55 Error: Named parameter $b overwrites previous argument @63
#56 Error: Named parameter $b overwrites previous argument @64
#57 Error: Named parameter $b overwrites previous argument @65
#58 Error: Named parameter $b overwrites previous argument @66
#59 Error: Named parameter $b overwrites previous argument @67
#60 Error: Named parameter $b overwrites previous argument @68"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 22 (S-195): a literal name after an unpacking that carries the same name is refused.
#[test]
fn the_twenty_second_review_literal_dup_root_stays_cured() {
    let script = r##"set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function f($a=1,$b=2){return [$a,$b];}
function v($a=1,...$r){return [$a,$r];}
class C{public $p; function __construct($a=1,$b=2){$this->p=[$a,$b];} function m($a=1,$b=2){return [$a,$b];} static function s($a=1,$b=2){return [$a,$b];} function v($a=1,...$r){return [$a,$r];} static function sv($a=1,...$r){return [$a,$r];}
 function __invoke($a=1,$b=2){return [$a,$b];}}
class M{function __call($n,$x){return [$n,$x];} static function __callStatic($n,$x){return [$n,$x];}}
$o=new C;$mm='m';$cc='C';$ff='f';$cl=function($a=1,$b=2){return [$a,$b];};$fc=f(...);$M=new M;
t(fn()=>f(...['b'=>1],...[2,3],b: 4));
t(fn()=>C::s(...['b'=>1],...[2,3],b: 4));
t(fn()=>$cc::s(...['b'=>1],...[2,3],b: 4));
t(fn()=>(new C(...['b'=>1],...[2,3],b: 4))->p);
t(fn()=>(new $cc(...['b'=>1],...[2,3],b: 4))->p);
t(fn()=>v(...['b'=>1],...[2,3],b: 4));
t(fn()=>C::sv(...['b'=>1],...[2,3],b: 4));
t(fn()=>M::zz(...['b'=>1],...[2,3],b: 4));
t(fn()=>f(...['a'=>1],...[2,3],a: 4));
t(fn()=>C::s(...['a'=>1],...[2,3],a: 4));
t(fn()=>$cc::s(...['a'=>1],...[2,3],a: 4));
t(fn()=>(new C(...['a'=>1],...[2,3],a: 4))->p);
t(fn()=>(new $cc(...['a'=>1],...[2,3],a: 4))->p);
t(fn()=>v(...['a'=>1],...[2,3],a: 4));
t(fn()=>C::sv(...['a'=>1],...[2,3],a: 4));
t(fn()=>M::zz(...['a'=>1],...[2,3],a: 4));"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 Error: Named parameter $b overwrites previous argument @9
#2 Error: Named parameter $b overwrites previous argument @10
#3 Error: Named parameter $b overwrites previous argument @11
#4 Error: Named parameter $b overwrites previous argument @12
#5 Error: Named parameter $b overwrites previous argument @13
#6 Error: Named parameter $b overwrites previous argument @14
#7 Error: Named parameter $b overwrites previous argument @15
#8 Error: Named parameter $b overwrites previous argument @16
#9 Error: Named parameter $a overwrites previous argument @17
#10 Error: Named parameter $a overwrites previous argument @18
#11 Error: Named parameter $a overwrites previous argument @19
#12 Error: Named parameter $a overwrites previous argument @20
#13 Error: Named parameter $a overwrites previous argument @21
#14 Error: Named parameter $a overwrites previous argument @22
#15 Error: Named parameter $a overwrites previous argument @23
#16 Error: Named parameter $a overwrites previous argument @24"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 23 (S-195): `Enum::from` / `tryFrom` bind and refuse named arguments as a one-parameter function
/// does (unknown name, name given twice, positional after a name in one unpacking).
#[test]
fn the_twenty_third_review_enum_root_stays_cured() {
    let script = r##"set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
enum Z:int{case Zero=0;case One=1; static function viaSelf(...$x){return self::from(...$x);}}
enum S:string{case Emp='';case A='a';}
$z='Z';$from='from';
t(fn()=>Z::from(...['k'=>1,5]));
t(fn()=>S::from(...['k'=>1,'q']));
t(fn()=>Z::from(...['k'=>1,'x']));
t(fn()=>Z::tryFrom(...['k'=>1,[]]));
t(fn()=>S::tryFrom(...['k'=>1,new stdClass]));
t(fn()=>Z::from(...['value'=>1,7]));
t(fn()=>Z::tryFrom(...['value'=>1,[]]));
t(fn()=>Z::from(...['k'=>1],...[5]));
t(fn()=>$z::from(...['k'=>1,5]));
t(fn()=>Z::$from(...['k'=>1,5]));
t(fn()=>Z::viaSelf(...['k'=>1,5]));
t(fn()=>Z::from(...['value'=>5],...['value'=>1]));
t(fn()=>Z::from(1, value: 1));
t(fn()=>Z::tryFrom(value: 1));
t(fn()=>Z::from(...['value'=>1]));
t(fn()=>Z::tryFrom(...[9]));"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 Error: Unknown named parameter $k @6
#2 Error: Unknown named parameter $k @7
#3 Error: Unknown named parameter $k @8
#4 Error: Unknown named parameter $k @9
#5 Error: Unknown named parameter $k @10
#6 Error: Cannot use positional argument after named argument during unpacking @11
#7 Error: Cannot use positional argument after named argument during unpacking @12
#8 Error: Unknown named parameter $k @13
#9 Error: Unknown named parameter $k @14
#10 Error: Unknown named parameter $k @15
#11 Error: Cannot use positional argument after named argument during unpacking @16
#12 Error: Named parameter $value overwrites previous argument @17
#13 Error: Named parameter $value overwrites previous argument @18
#14 ok 1
#15 ok 1
#16 ok null"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 24 (S-195): a positional after the name `value` is one argument too many for `Enum::from`.
#[test]
fn the_twenty_fourth_review_enum_surplus_stays_refused() {
    let script = r##"function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
enum Z:int{case A=0;case B=1;}
t(fn()=>Z::from(...['value'=>1],...[5]));
t(fn()=>Z::from(...['value'=>1],...[5],...[6]));
t(function(){$z=Z::A;return $z::from(...['value'=>1],...[2]);});
t(function(){$m='from';return Z::$m(...['value'=>1],...[2]);});
t(function(){$f='Z::from';return $f(...['value'=>1],...[2]);});
t(function(){$f=[Z::class,'from'];return $f(...['value'=>1],...[2]);});"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 ArgumentCountError: Z::from() expects exactly 1 argument, 2 given
#2 ArgumentCountError: Z::from() expects exactly 1 argument, 3 given
#3 ArgumentCountError: Z::from() expects exactly 1 argument, 2 given
#4 ArgumentCountError: Z::from() expects exactly 1 argument, 2 given
#5 ArgumentCountError: Z::from() expects exactly 1 argument, 2 given
#6 ArgumentCountError: Z::from() expects exactly 1 argument, 2 given"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 24 (S-195): a positional that follows a name past the last parameter of a prelude callee is
/// refused with Zend's count error.
#[test]
fn the_twenty_fourth_review_prelude_surplus_stays_refused() {
    let script = r##"function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
t(fn()=>get_class(new SplFixedArray(...['size'=>3],...[1])));
t(fn()=>get_class(WeakReference::create(...['object'=>new stdClass],...[1])));
t(fn()=>(new ArrayObject([1]))->offsetGet(...['key'=>0],...[1]));
t(fn()=>(new DateTime('2020-01-01'))->format(...['format'=>'Y'],...['m']));
t(fn()=>get_class(new ReflectionClass(...['objectOrClass'=>'stdClass'],...[1])));
t(fn()=>get_class(new ArrayIterator(...['array'=>[1]],...[0],...[0])));
t(fn()=>(new SplStack)->push(...['value'=>1],...[2]));"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 ArgumentCountError: SplFixedArray::__construct() expects at most 1 argument, 2 given
#2 ArgumentCountError: WeakReference::create() expects exactly 1 argument, 2 given
#3 ArgumentCountError: ArrayObject::offsetGet() expects exactly 1 argument, 2 given
#4 ArgumentCountError: DateTime::format() expects exactly 1 argument, 2 given
#5 ArgumentCountError: ReflectionClass::__construct() expects exactly 1 argument, 2 given
#6 ArgumentCountError: ArrayIterator::__construct() expects at most 2 arguments, 3 given
#7 ArgumentCountError: SplDoublyLinkedList::push() expects exactly 1 argument, 2 given"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 25 (S-195): `ArrayObject::__construct` reads `$iteratorClass` as a string (a Stringable object is a
/// class name too) before checking it.
#[test]
fn the_twenty_fifth_review_iterator_class_root_stays_cured() {
    let script = r##"function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class S{function __toString(){return 'ArrayIterator';}}
class A1 extends ArrayObject{}
t(fn()=>count(new ArrayObject([1,2],0,new S)));
t(fn()=>count(new A1([1,2],0,new S)));
t(fn()=>count((new ReflectionClass('ArrayObject'))->newInstanceArgs([[1,2,3],0,new S])));
t(fn()=>count(new ArrayObject([1,2],0,'ArrayIterator')));
t(fn()=>count(new ArrayObject([1],0,0)));
t(fn()=>count(new ArrayObject([1],0,'stdClass')));"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 ok 2
#2 ok 2
#3 ok 3
#4 ok 2
#5 TypeError: ArrayObject::__construct(): Argument #3 ($iteratorClass) must be a class name derived from ArrayIterator, 0 given
#6 TypeError: ArrayObject::__construct(): Argument #3 ($iteratorClass) must be a class name derived from ArrayIterator, stdClass given"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 26 (S-195): `ArrayObject::__construct` refuses a wrong `$array` / `$flags` before it reads
/// `$iteratorClass` (no `__toString`, no autoload for a call the first parameters already fail).
#[test]
fn the_twenty_sixth_review_ctor_order_root_stays_cured() {
    let script = r##"function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
class S2{public $n=0; function __toString(){ $this->n++; return 'ArrayIterator';}}
spl_autoload_register(function($c){echo "[load $c]";});
t(function(){$s=new S2;try{new ArrayObject([],'x',$s);}catch(Throwable $e){}return $s->n;});
t(function(){$s=new S2;try{new ArrayObject('str',0,$s);}catch(Throwable $e){}return $s->n;});
t(function(){try{new ArrayObject([],[],'LazyX');}catch(Throwable $e){}return 1;});
t(function(){$s=new S2;try{new ArrayObject(5,0,$s);}catch(Throwable $e){}return $s->n;});
t(fn()=>count(new ArrayObject('str')));
t(fn()=>count(new ArrayObject([], 'x')));
t(fn()=>count(new ArrayObject([], '5 apples')));
t(fn()=>count(new ArrayObject([1], ' 5', 'ArrayIterator')));
t(fn()=>count(new ArrayObject(true)));"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 ok 0
#2 ok 0
#3 ok 1
#4 ok 0
#5 TypeError: ArrayObject::__construct(): Argument #1 ($array) must be of type array, string given
#6 TypeError: ArrayObject::__construct(): Argument #2 ($flags) must be of type int, string given
#7 TypeError: ArrayObject::__construct(): Argument #2 ($flags) must be of type int, string given
#8 ok 1
#9 TypeError: ArrayObject::__construct(): Argument #1 ($array) must be of type array, true given"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 27 (S-195): `static::m(...)` wraps the method of the late-static class, so the names of a
/// spread bind on the parameters of the override.
#[test]
fn the_twenty_seventh_review_lsb_fcc_root_stays_cured() {
    let script = r##"// static::m(...) loses late static binding (declared debt, same on s192): the first-class callable is B::m, not D::m.
// s192 handed a named unpacking to it BY POSITION (no error; a constant result even equals the oracle's);
// the candidate binds the names on the wrong callee and raises an error the oracle does not raise.
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class B{
 static function m($a=1){return 1;}
 static function w($a=1){return [static::class,__FUNCTION__,func_get_args()];}
 static function v($a=1,int ...$r){return 1;}
 function i($a=1){return 1;}
 static function viaM(array $args){$f=static::m(...);return $f(...$args);}
 static function viaW(array $args){$f=static::w(...);return $f(...$args);}
 static function viaV(array $args){$f=static::v(...);return $f(...$args);}
 static function cufaM(array $args){return call_user_func_array(static::m(...),$args);}
 function viaI(array $args){$f=static::i(...);return $f(...$args);}
}
class D extends B{
 static function m($x=1,$y=2){return 1;}
 static function w($x=1,$y=2){return [static::class,__FUNCTION__,func_get_args()];}
 static function v($x=1,$y=2,...$r){return 1;}
 function i($x=1,$y=2){return 1;}
}
t(fn()=>D::viaM(['y'=>5]));
t(fn()=>D::viaM(['x'=>5]));
t(fn()=>D::viaV(['y'=>'s']));
t(fn()=>D::cufaM(['y'=>5]));
t(fn()=>(new D)->viaI(['y'=>5]));
t(fn()=>D::viaW(['y'=>5]));"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 ok 1
#2 ok 1
#3 ok 1
#4 ok 1
#5 ok 1
#6 ok ["D","w",[1,5]]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// S-195, own matrix of round 27: a method hidden from the creating scope falls to `__call` / `__callStatic`; the
/// trampoline of a written-out `Closure::fromCallable` refuses names, the one of the `f(...)` syntax takes them.
#[test]
fn the_twenty_seventh_review_trampoline_stays_cured() {
    let script = r##"function t($l,callable $f){echo "$l: ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class G { private function j($q=1){return 'G::j';} private static function s($q=1){return 'G::s';} function __call($n,$a){return ['__call',$n,$a];} static function __callStatic($n,$a){return ['__callStatic',$n,$a];}
  static function in(){ return [static::zz(...), self::zz(...), G::zz(...)]; } }
$g=new G; $A=['q'=>1];
t('fc inst hidden', fn()=>(Closure::fromCallable([$g,'j']))(...$A));
t('fc inst missing', fn()=>(Closure::fromCallable([$g,'nope']))(...$A));
t('fc static hidden', fn()=>(Closure::fromCallable('G::s'))(...$A));
t('fc static hidden arr', fn()=>(Closure::fromCallable(['G','s']))(...$A));
t('fc static missing', fn()=>(Closure::fromCallable('G::nope'))(...$A));
t('fcc inst hidden', fn()=>($g->j(...))(...$A));
t('fcc inst missing', fn()=>($g->nope(...))(...$A));
t('fcc static hidden', fn()=>(G::s(...))(...$A));
t('fcc static missing', fn()=>(G::nope(...))(...$A));
foreach(G::in() as $i=>$f) t("in $i", fn()=>$f(...$A));
t('cufa inst hidden', fn()=>call_user_func_array([$g,'j'],$A));
t('cufa fc', fn()=>call_user_func_array(Closure::fromCallable([$g,'j']),$A));
t('pos fc', fn()=>(Closure::fromCallable([$g,'j']))(1,2));
t('pos fc static', fn()=>(Closure::fromCallable('G::s'))(1,2));
t('fc dyn value', fn()=>([$g,'j'](...))(...$A));
t('fc str value', fn()=>('G::s'(...))(...$A));
$h=[$g,'nope']; t('var fcc', fn()=>($h(...))(...$A));
t('cufa fcc', fn()=>call_user_func_array($g->j(...),$A));
t('refl', fn()=>(new ReflectionFunction(Closure::fromCallable([$g,'j'])))->getName());
t('refl fcc', fn()=>(new ReflectionFunction($g->j(...)))->getName());
t('is_callable name', function() use($g){ is_callable(Closure::fromCallable([$g,'j']), false, $n); return $n; });
t('array_map', fn()=>array_map(Closure::fromCallable([$g,'j']), [1,2]));"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"fc inst hidden: Error: Unknown named parameter $q
fc inst missing: Error: Unknown named parameter $q
fc static hidden: Error: Unknown named parameter $q
fc static hidden arr: Error: Unknown named parameter $q
fc static missing: Error: Unknown named parameter $q
fcc inst hidden: ["__call","j",{"q":1}]
fcc inst missing: ["__call","nope",{"q":1}]
fcc static hidden: ["__callStatic","s",{"q":1}]
fcc static missing: ["__callStatic","nope",{"q":1}]
in 0: ["__callStatic","zz",{"q":1}]
in 1: ["__callStatic","zz",{"q":1}]
in 2: ["__callStatic","zz",{"q":1}]
cufa inst hidden: ["__call","j",{"q":1}]
cufa fc: Error: Unknown named parameter $q
pos fc: ["__call","j",[1,2]]
pos fc static: ["__callStatic","s",[1,2]]
fc dyn value: ["__call","j",{"q":1}]
fc str value: ["__callStatic","s",{"q":1}]
var fcc: ["__call","nope",{"q":1}]
cufa fcc: ["__call","j",{"q":1}]
refl: "j"
refl fcc: "j"
is_callable name: "G::j"
array_map: [["__call","j",[1]],["__call","j",[2]]]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 28 (S-195): the trampoline of a hidden method is named after the class declaring the magic receiver.
#[test]
fn the_twenty_eighth_review_trampoline_name_stays_cured() {
    let script = r##"function t($l,callable $f){echo "$l: ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}

class B{ private static function pv($a=1){return 'B::pv';} static function mk(){ return static::pv(...); }
  static function __callStatic($n,$a){return ['cs',$n,$a];} }
class E extends B{ private static function pv($q=1){return 'E::pv';} }
t('#1 name', function(){ is_callable(E::mk(), false, $n); return $n; });
t('#2 call', fn()=>(E::mk())(4));"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 name: "B::pv"
#2 call: ["cs","pv",[4]]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 28 (S-195): the closure of `static::m(...)` is named after the class declaring `m`.
#[test]
fn the_twenty_eighth_review_inherited_name_stays_cured() {
    let script = r##"function t($l,callable $f){echo "$l: ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}

class A{ static function m($a=0){ return 1; } static function mk(){ return static::m(...); } }
class B extends A{}
t('#1 name', function(){ is_callable(B::mk(), false, $n); return $n; });
t('#2 name base', function(){ is_callable(A::mk(), false, $n); return $n; });"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 name: "A::m"
#2 name base: "A::m""##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 28 (S-195): `$this->m(...)` wraps the private method of the creating scope, not the public one below.
#[test]
fn the_twenty_eighth_review_private_shadow_stays_cured() {
    let script = r##"function t($l,callable $f){echo "$l: ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}

class A{ private function m($pa=0){ return ['A::m',$pa]; } function mk(){ return $this->m(...); } function fc(){ return Closure::fromCallable([$this,'m']); } }
class B extends A{ public function m($pb=0){ return ['B::m',$pb]; } }
t('#1 fcc named', fn()=>((new B)->mk())(...['pa'=>1]));
t('#2 fcc cufa', fn()=>call_user_func_array((new B)->mk(),['pa'=>1]));
t('#3 fromCallable named', fn()=>((new B)->fc())(...['pa'=>1]));
t('#4 fcc positional', fn()=>((new B)->mk())(1));"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 fcc named: ["A::m",1]
#2 fcc cufa: ["A::m",1]
#3 fromCallable named: ["A::m",1]
#4 fcc positional: ["A::m",1]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 28 (S-195): a written-out `Closure::fromCallable` takes exactly one argument (the mark of the
/// `f(...)` syntax is not an argument); a static method closure takes no instance, a method closure no new scope.
#[test]
fn the_twenty_eighth_review_marks_and_binding_stay_cured() {
    let script = r##"function t($l,callable $f){echo "$l: ";try{$r=@$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class N { static function pub($q=1){return 'N::pub';} private function j(){} function __call($n,$a){return ['__call',$n,$a];} function um($a=0){return ['um',static::class];} function mk(){ return static::um(...); } }
class M extends N {}
t('two arguments', fn()=>Closure::fromCallable([new N,'j'], true)(1));
t('zero arguments', fn()=>Closure::fromCallable());
t('static closure, instance', function(){ $g=(N::pub(...))->bindTo(new N); return $g===null?'NULL':$g(); });
t('scope of a method closure', function(){ $g=Closure::bind((new N)->um(...), null, 'M'); return $g===null?'NULL':$g(); });
t('instance method through static, rebound', function(){ $g=(new M)->mk()->bindTo(new M); return $g===null?'NULL':$g(); });"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"two arguments: ArgumentCountError: Closure::fromCallable() expects exactly 1 argument, 2 given
zero arguments: ArgumentCountError: Closure::fromCallable() expects exactly 1 argument, 0 given
static closure, instance: "NULL"
scope of a method closure: "NULL"
instance method through static, rebound: ["um","M"]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 29 (S-195): a class-named trampoline made where `$this` is an instance of the class is made on `$this`
/// (`__call`, not static), so it can be bound to another instance.
#[test]
fn the_twenty_ninth_review_instance_context_stays_cured() {
    let script = r##"function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
// A trampoline made from a class-name target inside an instance method: s192 gave a bindable closure (as the oracle),
// the candidate marks it static and bindTo/bind/call with an object warn and return null.
class S{ public $id=1;
 public function __call($n,$a){return ['call',$this->id,$n,$a];}
 public static function __callStatic($n,$a){return ['cs',$n,$a];}
 function a(){return static::nope(...);} function b(){return self::nope(...);} function c(){return S::nope(...);} function d(){return Closure::fromCallable(['S','nope']);} }
class S2 extends S{ public $id=2; }
$s=new S;
foreach(['a','b','c','d'] as $w){
 t(fn()=>(new ReflectionFunction($s->$w()))->isStatic());
 t(fn()=>($s->$w()->bindTo(new S2))(6));
 t(fn()=>(Closure::bind($s->$w(),new S2,S::class))(6));
 t(fn()=>get_class($s->$w()->bindTo(new S2,'static')));
}"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 ok false
#2 ok ["call",2,"nope",[6]]
#3 ok ["call",2,"nope",[6]]
#4 ok "Closure"
#5 ok false
#6 ok ["call",2,"nope",[6]]
#7 ok ["call",2,"nope",[6]]
#8 ok "Closure"
#9 ok false
#10 ok ["call",2,"nope",[6]]
#11 ok ["call",2,"nope",[6]]
#12 ok "Closure"
#13 ok false
#14 ok ["call",2,"nope",[6]]
#15 ok ["call",2,"nope",[6]]
#16 ok "Closure""##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 29 (S-195): the scope of a trampoline is the class declaring the magic receiver.
#[test]
fn the_twenty_ninth_review_trampoline_scope_stays_cured() {
    let script = r##"function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
// A __call trampoline made on an object of a SUBCLASS: its scope is the class declaring __call (Zend), so binding
// with that scope is legal; the candidate keeps the object's class as scope and refuses ("Cannot rebind scope").
class S{ public $id=1; public function __call($n,$a){return ['call',$this->id,$n,$a];} function mk(){return $this->nope(...);} }
class S2 extends S{ public $id=2; }
$o=new S2;
t(fn()=>(Closure::bind($o->mk(),new S,S::class))(1));
t(fn()=>(Closure::bind($o->mk(),new S2,S::class))(2));
t(fn()=>($o->mk()->bindTo(new S2,S::class))(3));
t(fn()=>($o->mk()->bindTo(new S2,'S'))(4));
t(fn()=>($o->mk()->bindTo(new S2,new S))(5));
t(fn()=>(Closure::bind($o->nope(...),new S2,S::class))(6));
t(fn()=>(Closure::bind(Closure::fromCallable([$o,'nope']),new S2,S::class))(7));"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 ok ["call",1,"nope",[1]]
#2 ok ["call",2,"nope",[2]]
#3 ok ["call",2,"nope",[3]]
#4 ok ["call",2,"nope",[4]]
#5 ok ["call",2,"nope",[5]]
#6 ok ["call",2,"nope",[6]]
#7 ok ["call",2,"nope",[7]]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 29 (S-195): a method closure is not bound to an object of an unrelated class (Warning, null).
#[test]
fn the_twenty_ninth_review_foreign_object_stays_refused() {
    let script = r##"// The closure of a method bound to an object of an UNRELATED class: the oracle refuses the binding (Warning, null), s192 raised
// an Error at the call; the candidate runs the method (even a private one) with the foreign object as $this.
set_error_handler(function($no,$s){echo "Warning: $s | ";return true;});
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class K{ public $id='k'; private function pm(){return ['K::pm',$this->id,static::class];} static function sm(){return ['K::sm',static::class];} function im(){return ['K::im',$this->id];}
 function mk($w){return match($w){'pm'=>$this->pm(...),'sm'=>$this->sm(...),'im'=>$this->im(...),'fpm'=>Closure::fromCallable([$this,'pm'])};} }
class X{ public $id='x'; }
foreach(['pm','sm','im','fpm'] as $w){
 t(function()use($w){$c=(new K)->mk($w)->bindTo(new X); return $c===null?null:$c();});
 t(function()use($w){$c=Closure::bind((new K)->mk($w),new X,K::class); return $c===null?null:$c();});
 t(function()use($w){$c=Closure::bind((new K)->mk($w),new X,'static'); return $c===null?null:$c();});
}"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 Warning: Cannot bind method K::pm() to object of class X, this will be an error in PHP 9 | ok null
#2 Warning: Cannot bind method K::pm() to object of class X, this will be an error in PHP 9 | ok null
#3 Warning: Cannot bind method K::pm() to object of class X, this will be an error in PHP 9 | ok null
#4 Warning: Cannot bind an instance to a static closure, this will be an error in PHP 9 | ok null
#5 Warning: Cannot bind an instance to a static closure, this will be an error in PHP 9 | ok null
#6 Warning: Cannot bind an instance to a static closure, this will be an error in PHP 9 | ok null
#7 Warning: Cannot bind method K::im() to object of class X, this will be an error in PHP 9 | ok null
#8 Warning: Cannot bind method K::im() to object of class X, this will be an error in PHP 9 | ok null
#9 Warning: Cannot bind method K::im() to object of class X, this will be an error in PHP 9 | ok null
#10 Warning: Cannot bind method K::pm() to object of class X, this will be an error in PHP 9 | ok null
#11 Warning: Cannot bind method K::pm() to object of class X, this will be an error in PHP 9 | ok null
#12 Warning: Cannot bind method K::pm() to object of class X, this will be an error in PHP 9 | ok null"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 30 (S-195): `m1_self_in_rebound_closure_bindto` — the creation rules of a method closure made outside the named class.
#[test]
fn the_thirtieth_review_self_in_rebound_closure_bindto_stays_cured() {
    let script = r##"set_error_handler(function($no,$s){ echo "[E$no:$s] "; return true; });
$n=0;
function t(callable $f){global $n;$n++;echo "#$n ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function st($f){ $r=new ReflectionFunction($f); $o=$r->getClosureThis(); return [$r->isStatic(),$r->getClosureScopeClass()?->getName(),is_object($o)?get_class($o):null,$r->getName()]; }
function b($g){ return $g===null?'NULL':$g(2); }
class P{ public function um($a=0){return ['P::um',get_class($this),$a];} protected function om($a=0){return ['P::om',get_class($this),$a];}
 function __call($n,$a){return ['P::call',get_class($this),$n,$a];} }
class K extends P{}
class C extends K{ protected function om($a=0){return ['C::om',get_class($this),$a];}
 function mk($k){ return function() use($k){ switch($k){ case 'om': return self::om(...); case 'um': return self::um(...); case 'nope': return self::nope(...);} }; } }
class X{ public function um($a=0){return ['X::um',get_class($this),$a];} function __call($n,$a){return ['X::call',get_class($this),$n,$a];} }
function mk($k,$o,$s){ $f=Closure::bind((new C)->mk($k),$o,$s); return $f(); }
t(fn()=>b(mk('om',new C,'K')->bindTo(new K,'P')));
t(fn()=>b(mk('om',new C,'K')->bindTo(new K)));
t(fn()=>b(mk('om',new K,'P')->bindTo(new K,'P')));
t(fn()=>b(mk('nope',new K,'P')->bindTo(new K,'P')));
t(fn()=>b(mk('nope',new K,'P')->bindTo(new K)));
t(fn()=>b(mk('nope',new K,'P')->bindTo(new C)));
t(fn()=>b(mk('um',new X,'X')->bindTo(new X)));
t(fn()=>b(mk('nope',new X,'X')->bindTo(new X)));
t(fn()=>b(mk('um',new K,'P')->bindTo(new K,'P')));
t(fn()=>b(mk('um',new K,'P')->bindTo(new K)));
t(fn()=>mk('um',new K,'P')->call(new K,3));
t(fn()=>mk('om',new C,'K')->call(new K,3));"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 ["P::om","K",2]
#2 ["P::om","K",2]
#3 ["P::om","K",2]
#4 ["P::call","K","nope",[2]]
#5 ["P::call","K","nope",[2]]
#6 ["P::call","C","nope",[2]]
#7 ["X::um","X",2]
#8 ["X::call","X","nope",[2]]
#9 ["P::um","K",2]
#10 ["P::um","K",2]
#11 [E2:Cannot rebind scope of closure created from method, this will be an error in PHP 9] null
#12 [E2:Cannot rebind scope of closure created from method, this will be an error in PHP 9] null"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 30 (S-195): `m2_sibling_protected_falls_to_callstatic` — the creation rules of a method closure made outside the named class.
#[test]
fn the_thirtieth_review_sibling_protected_falls_to_callstatic_stays_cured() {
    let script = r##"set_error_handler(function($no,$s){ echo "[E$no:$s] "; return true; });
$n=0;
function t(callable $f){global $n;$n++;echo "#$n ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function st($f){ $r=new ReflectionFunction($f); $o=$r->getClosureThis(); return [$r->isStatic(),$r->getClosureScopeClass()?->getName(),is_object($o)?get_class($o):null,$r->getName()]; }
function b($g){ return $g===null?'NULL':$g(2); }
class P{ protected function om($a=0){return ['P::om',get_class($this),$a];}
 static function __callStatic($n,$a){return ['P::callStatic',static::class,$n,$a];} }
class C extends P{ protected function om($a=0){return ['C::om',get_class($this),$a];} }
class S extends P{
 function i($k){ switch($k){ case 1: return C::om(...); case 2: return Closure::fromCallable(['C','om']); case 3: return Closure::fromCallable('C::om'); } }
 static function s($k){ switch($k){ case 1: return C::om(...); case 2: return Closure::fromCallable(['C','om']); case 3: return Closure::fromCallable('C::om'); } }
}
t(fn()=>st((new S)->i(1)));
t(fn()=>(new S)->i(1)(1));
t(fn()=>st((new S)->i(2)));
t(fn()=>(new S)->i(2)(1));
t(fn()=>st((new S)->i(3)));
t(fn()=>(new S)->i(3)(1));
t(fn()=>st(S::s(1)));
t(fn()=>S::s(1)(1));
t(fn()=>S::s(2)(1));
t(fn()=>S::s(3)(1));"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 Error: Non-static method C::om() cannot be called statically
#2 Error: Non-static method C::om() cannot be called statically
#3 TypeError: Failed to create closure from callable: non-static method C::om() cannot be called statically
#4 TypeError: Failed to create closure from callable: non-static method C::om() cannot be called statically
#5 TypeError: Failed to create closure from callable: non-static method C::om() cannot be called statically
#6 TypeError: Failed to create closure from callable: non-static method C::om() cannot be called statically
#7 Error: Non-static method C::om() cannot be called statically
#8 Error: Non-static method C::om() cannot be called statically
#9 TypeError: Failed to create closure from callable: non-static method C::om() cannot be called statically
#10 TypeError: Failed to create closure from callable: non-static method C::om() cannot be called statically"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 30 (S-195): `m3_static_private_redeclared_instance_ctx` — the creation rules of a method closure made outside the named class.
#[test]
fn the_thirtieth_review_static_private_redeclared_instance_ctx_stays_cured() {
    let script = r##"set_error_handler(function($no,$s){ echo "[E$no:$s] "; return true; });
$n=0;
function t(callable $f){global $n;$n++;echo "#$n ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function st($f){ $r=new ReflectionFunction($f); $o=$r->getClosureThis(); return [$r->isStatic(),$r->getClosureScopeClass()?->getName(),is_object($o)?get_class($o):null,$r->getName()]; }
function b($g){ return $g===null?'NULL':$g(2); }
class P{ private function pm($a=0){return ['P::pm',get_class($this),$a];}
 function i(){ return static::pm(...); } function c(){ return (function(){ return static::pm(...); })(); } function a(){ return (fn()=>static::pm(...))(); } }
class K extends P{ private function pm($a=0){return ['K::pm',get_class($this),$a];} }
t(fn()=>(new K)->i()(1));
t(fn()=>(new K)->c()(1));
t(fn()=>(new K)->a()(1));
t(fn()=>(new P)->i()(1));"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 Error: Call to private method K::pm() from scope P
#2 Error: Call to private method K::pm() from scope P
#3 Error: Call to private method K::pm() from scope P
#4 ["P::pm","P",1]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 30 (S-195): `m4_static_private_in_closure_bound_to_scope` — the creation rules of a method closure made outside the named class.
#[test]
fn the_thirtieth_review_static_private_in_closure_bound_to_scope_stays_cured() {
    let script = r##"set_error_handler(function($no,$s){ echo "[E$no:$s] "; return true; });
$n=0;
function t(callable $f){global $n;$n++;echo "#$n ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function st($f){ $r=new ReflectionFunction($f); $o=$r->getClosureThis(); return [$r->isStatic(),$r->getClosureScopeClass()?->getName(),is_object($o)?get_class($o):null,$r->getName()]; }
function b($g){ return $g===null?'NULL':$g(2); }
class P{ function mk(){ return function(){ return static::pm(...); }; } function mk2(){ return function(){ return self::pm(...); }; } 
 static function __callStatic($n,$a){return ['P::callStatic',static::class,$n,$a];} }
class Q{ function mk(){ return function(){ return static::pm(...); }; } }
class X{ private function pm($a=0){return ['X::pm',get_class($this),$a];} }
t(fn()=>st(Closure::bind((new Q)->mk(),null,'X')()));
t(fn()=>Closure::bind((new Q)->mk(),null,'X')()->bindTo(new X)(2));
t(fn()=>st(Closure::bind((new P)->mk(),null,'X')()));
t(fn()=>st(Closure::bind((new P)->mk2(),null,'X')()));
t(fn()=>Closure::bind((new P)->mk2(),null,'X')()(1));"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 Error: Non-static method X::pm() cannot be called statically
#2 Error: Non-static method X::pm() cannot be called statically
#3 Error: Non-static method X::pm() cannot be called statically
#4 Error: Non-static method X::pm() cannot be called statically
#5 Error: Non-static method X::pm() cannot be called statically"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 30 (S-195): `m5_trampoline_scope_named_parent_own_call` — the creation rules of a method closure made outside the named class.
#[test]
fn the_thirtieth_review_trampoline_scope_named_parent_own_call_stays_cured() {
    let script = r##"set_error_handler(function($no,$s){ echo "[E$no:$s] "; return true; });
$n=0;
function t(callable $f){global $n;$n++;echo "#$n ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function st($f){ $r=new ReflectionFunction($f); $o=$r->getClosureThis(); return [$r->isStatic(),$r->getClosureScopeClass()?->getName(),is_object($o)?get_class($o):null,$r->getName()]; }
function b($g){ return $g===null?'NULL':$g(2); }
class P{ private function pm($a=0){return ['P::pm',get_class($this),$a];} function __call($n,$a){return ['P::call',get_class($this),$n,$a];} }
class K extends P{ function __call($n,$a){return ['K::call',get_class($this),$n,$a];} function i(){ return P::pm(...); } }
t(fn()=>st((new K)->i()));
t(fn()=>(new K)->i()(1));
t(fn()=>b((new K)->i()->bindTo(new K,'P')));
t(fn()=>b((new K)->i()->bindTo(new K,'K')));"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 [false,"K","K","pm"]
#2 ["K::call","K","pm",[1]]
#3 [E2:Cannot rebind scope of closure created from method, this will be an error in PHP 9] "NULL"
#4 ["K::call","K","pm",[2]]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 30 (S-195): `m6_static_frame_called_on_instance` — the creation rules of a method closure made outside the named class.
#[test]
fn the_thirtieth_review_static_frame_called_on_instance_stays_cured() {
    let script = r##"set_error_handler(function($no,$s){ echo "[E$no:$s] "; return true; });
$n=0;
function t(callable $f){global $n;$n++;echo "#$n ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function st($f){ $r=new ReflectionFunction($f); $o=$r->getClosureThis(); return [$r->isStatic(),$r->getClosureScopeClass()?->getName(),is_object($o)?get_class($o):null,$r->getName()]; }
function b($g){ return $g===null?'NULL':$g(2); }
class P{ public function um($a=0){return ['P::um',get_class($this),$a];}
 static function stat($k){ switch($k){ case 1: return static::um(...); case 2: return self::um(...); case 3: return P::um(...); case 4: return Closure::fromCallable(['P','um']); } }
 function viaThis($k){ return $this->stat($k); } function viaSelf($k){ return self::stat($k); } }
t(fn()=>(new P)->viaThis(1)(1));
t(fn()=>(new P)->viaThis(2)(1));
t(fn()=>(new P)->viaThis(3)(1));
t(fn()=>(new P)->viaThis(4)(1));
t(fn()=>(new P)->viaSelf(1)(1));
t(fn()=>st((new P)->viaSelf(3)));
t(fn()=>P::stat(1)(1));"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 Error: Non-static method P::um() cannot be called statically
#2 Error: Non-static method P::um() cannot be called statically
#3 Error: Non-static method P::um() cannot be called statically
#4 TypeError: Failed to create closure from callable: non-static method P::um() cannot be called statically
#5 Error: Non-static method P::um() cannot be called statically
#6 Error: Non-static method P::um() cannot be called statically
#7 Error: Non-static method P::um() cannot be called statically"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 30 (S-195): `m7_static_abstract_instance_method_no_object` — the creation rules of a method closure made outside the named class.
#[test]
fn the_thirtieth_review_static_abstract_instance_method_no_object_stays_cured() {
    let script = r##"set_error_handler(function($no,$s){ echo "[E$no:$s] "; return true; });
$n=0;
function t(callable $f){global $n;$n++;echo "#$n ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function st($f){ $r=new ReflectionFunction($f); $o=$r->getClosureThis(); return [$r->isStatic(),$r->getClosureScopeClass()?->getName(),is_object($o)?get_class($o):null,$r->getName()]; }
function b($g){ return $g===null?'NULL':$g(2); }
abstract class A{ abstract function am($a=0); static function sg(){ return static::am(...); } }
class B extends A{ function am($a=0){return ['B::am',$a];} }
t(fn()=>st(B::sg()));
t(fn()=>b(B::sg()->bindTo(new B)));"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 Error: Non-static method B::am() cannot be called statically
#2 Error: Non-static method B::am() cannot be called statically"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 31 (S-195): `m2_static_arrow_fn_holds_this` — no `$this` of the frame where Zend has none.
#[test]
fn the_thirty_first_review_static_arrow_fn_holds_this_stays_cured() {
    let script = r##"function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

class P { function im(){return 'im:'.get_class($this);} function __call($n,$a){return "call:$n";} static function __callStatic($n,$a){return "cs:$n";}
  function a(){ return (static fn()=>static::magic(...))(); }
  function b(){ return (static fn()=>self::im(...))(); }
  function c(){ return (static fn()=>P::im(...))(); }
  function d(){ return (static fn()=>Closure::fromCallable([static::class,'im']))(); }
  function e(){ return (static fn()=>Closure::fromCallable('P::magic'))(); }
  function f(){ return (static function(){ return static::magic(...); })(); }
  function g(){ return (static fn()=>fn()=>static::magic(...))()(); }
  function h(){ return (static fn()=>P::magic())(); }
  function i(){ return (static fn()=>static::magic())(); }
  function j(){ return (static fn()=>call_user_func('P::magic'))(); }
  function k(){ return (static fn()=>is_callable([static::class,'im']))(); } }
foreach(range('a','k') as $i=>$m) t($i+1, function() use($m){ $r=(new P)->$m(); return $r instanceof Closure ? $r() : $r; });"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 "cs:magic"
#2 Error: Non-static method P::im() cannot be called statically
#3 Error: Non-static method P::im() cannot be called statically
#4 TypeError: Failed to create closure from callable: non-static method P::im() cannot be called statically
#5 "cs:magic"
#6 "cs:magic"
#7 "cs:magic"
#8 "cs:magic"
#9 "cs:magic"
#10 "cs:magic"
#11 false"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 31 (S-195): `m3_named_parent_call_scope` — no `$this` of the frame where Zend has none.
#[test]
fn the_thirty_first_review_named_parent_call_scope_stays_cured() {
    let script = r##"function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

class P { function im(){return 'im:'.get_class($this);}
  function tin($w){ return match($w){ 1=>Closure::fromCallable([static::class,'im']), 2=>Closure::fromCallable(static::class.'::im'), 3=>Closure::fromCallable(['K','im']), 4=>static::im(...), 5=>K::im(...) }; } }
class K extends P { function pName($w){ return P::tin($w); } function par($w){ return parent::tin($w); } function slf($w){ return self::tin($w); } function ths($w){ return $this->tin($w); } }
foreach(['pName','par','slf','ths'] as $m) foreach([1,2,3,4,5] as $w) t("$m$w", fn()=>(new K)->$m($w)());"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#pName1 TypeError: Failed to create closure from callable: non-static method K::im() cannot be called statically
#pName2 TypeError: Failed to create closure from callable: non-static method K::im() cannot be called statically
#pName3 TypeError: Failed to create closure from callable: non-static method K::im() cannot be called statically
#pName4 "im:K"
#pName5 "im:K"
#par1 TypeError: Failed to create closure from callable: non-static method K::im() cannot be called statically
#par2 TypeError: Failed to create closure from callable: non-static method K::im() cannot be called statically
#par3 TypeError: Failed to create closure from callable: non-static method K::im() cannot be called statically
#par4 "im:K"
#par5 "im:K"
#slf1 TypeError: Failed to create closure from callable: non-static method K::im() cannot be called statically
#slf2 TypeError: Failed to create closure from callable: non-static method K::im() cannot be called statically
#slf3 TypeError: Failed to create closure from callable: non-static method K::im() cannot be called statically
#slf4 "im:K"
#slf5 "im:K"
#ths1 TypeError: Failed to create closure from callable: non-static method K::im() cannot be called statically
#ths2 TypeError: Failed to create closure from callable: non-static method K::im() cannot be called statically
#ths3 TypeError: Failed to create closure from callable: non-static method K::im() cannot be called statically
#ths4 "im:K"
#ths5 "im:K""##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}
