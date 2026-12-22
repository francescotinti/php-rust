//! S-195, lot 31: the tail of the parser's message, settype in Zend's order, assert behind zend.assertions, __halt_compiler, a trait named where a class is wanted
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn s1() {
    check(r##"$u; settype($u,"int"); var_dump($u);"##, r##"int(0)"##, 0);
}

#[test]
fn s2() {
    check(r##"settype($undef,"array"); var_dump($undef);"##, r##"array(0) {
}"##, 0);
}

#[test]
fn s3() {
    check(r##"$a="12abc"; var_dump(settype($a,"integer"),$a);"##, r##"bool(true)
int(12)"##, 0);
}

#[test]
fn s4() {
    check(r##"$a=1.9; settype($a,"int"); var_dump($a);"##, r##"int(1)"##, 0);
}

#[test]
fn s5() {
    check(r##"$a="x"; $b=&$a; settype($a,"array"); var_dump($b);"##, r##"array(1) {
  [0]=>
  string(1) "x"
}"##, 0);
}

#[test]
fn s6() {
    check(r##"function f(){ static $s="5"; settype($s,"int"); var_dump($s); } f(); f();"##, r##"int(5)
int(5)"##, 0);
}

#[test]
fn s7() {
    check(r##"function g(){ global $G; settype($G,"string"); } $G=12; g(); var_dump($G);"##, r##"string(2) "12""##, 0);
}

#[test]
fn s8() {
    check(r##"$a=[1,2]; settype($a,"string"); var_dump($a);"##, r##"Warning: Array to string conversion in Command line code on line 1
string(5) "Array""##, 0);
}

#[test]
fn s9() {
    check(r##"$a=new stdClass; $a->x=1; settype($a,"array"); var_dump($a);"##, r##"array(1) {
  ["x"]=>
  int(1)
}"##, 0);
}

#[test]
fn s10() {
    check(r##"$a=["a"=>1]; settype($a,"object"); var_dump($a);"##, r##"object(stdClass)#1 (1) {
  ["a"]=>
  int(1)
}"##, 0);
}

#[test]
fn s11() {
    check(r##"$a=5; try { settype($a,"nope"); } catch (ValueError $e) { echo $e->getMessage(); } var_dump($a);"##, r##"settype(): Argument #2 ($type) must be a valid typeint(5)"##, 0);
}

#[test]
fn s12() {
    check(r##"$a=5; try { settype($a,"resource"); } catch (ValueError $e) { echo $e->getMessage(); } var_dump($a);"##, r##"Cannot convert to resource typeint(5)"##, 0);
}

#[test]
fn s13() {
    check(r##"$a="1"; settype($a,"bool"); var_dump($a); settype($a,"boolean"); settype($a,"float"); var_dump($a); settype($a,"double"); settype($a,"null"); var_dump($a);"##, r##"bool(true)
float(1)
NULL"##, 0);
}

#[test]
fn s14() {
    check(r##"class T{ function __toString(){return "ts";} } $a=new T; settype($a,"string"); var_dump($a);"##, r##"string(2) "ts""##, 0);
}

#[test]
fn s15() {
    check(r##"class N{} $a=new N; try{ settype($a,"string"); } catch(Error $e){ echo $e->getMessage(); }"##, r##"Object of class N could not be converted to string"##, 0);
}

#[test]
fn s16() {
    check(r##"$a=["k"=>"1"]; settype($a["k"],"int"); var_dump($a);"##, r##"array(1) {
  ["k"]=>
  int(1)
}"##, 0);
}

#[test]
fn s17() {
    check(r##"$o=new stdClass; $o->p="3"; settype($o->p,"int"); var_dump($o);"##, r##"object(stdClass)#1 (1) {
  ["p"]=>
  int(3)
}"##, 0);
}

#[test]
fn s18() {
    check(r##"$f="settype"; $a="7"; $f($a,"int"); var_dump($a);"##, r##"int(7)"##, 0);
}

#[test]
fn s19() {
    check(r##"$a="7"; $t="INT"; settype($a,$t); var_dump($a);"##, r##"int(7)"##, 0);
}

#[test]
fn s20() {
    check(r##"class P{ public int $i=1; } $p=new P; $r=&$p->i; try { settype($r,"string"); } catch(TypeError $e){ echo $e->getMessage(); } var_dump($p);"##, r##"object(P)#1 (1) {
  ["i"]=>
  &int(1)
}"##, 0);
}

#[test]
fn s21() {
    check(r##"function h(int $x){ settype($x,"string"); var_dump($x); } h(3);"##, r##"string(1) "3""##, 0);
}

#[test]
fn s22() {
    check(r##"$a=NAN; settype($a,"array"); var_dump($a);"##, r##"Warning: unexpected NAN value was coerced to array in Command line code on line 1
array(1) {
  [0]=>
  float(NAN)
}"##, 0);
}

#[test]
fn s23() {
    check(r##"$a=NAN; settype($a,"object"); var_dump($a); $b=NAN; settype($b,"null"); var_dump($b);"##, r##"Warning: unexpected NAN value was coerced to object in Command line code on line 1
object(stdClass)#1 (1) {
  ["scalar"]=>
  float(NAN)
}

Warning: unexpected NAN value was coerced to null in Command line code on line 1
NULL"##, 0);
}

#[test]
fn s24() {
    check(r##"$a=1; var_dump(settype($a, "string") && settype($a, "int"), $a);"##, r##"bool(true)
int(1)"##, 0);
}

#[test]
fn s25() {
    check(r##"$a=fopen("php://memory","r"); settype($a,"int"); var_dump($a > 0);"##, r##"bool(true)"##, 0);
}

#[test]
fn s26() {
    check(r##"$a="abc"; settype($a,"int"); var_dump($a);"##, r##"int(0)"##, 0);
}

#[test]
fn s27() {
    check(r##"$a=1e30; settype($a,"int"); var_dump($a);"##, r##"Warning: The float 1.0E+30 is not representable as an int, cast occurred in Command line code on line 1
int(5076964154930102272)"##, 0);
}

#[test]
fn s28() {
    check(r##"$a=[]; settype($a,"bool"); var_dump($a);"##, r##"bool(false)"##, 0);
}

#[test]
fn s29() {
    check(r##"namespace X; $a="5"; settype($a,"int"); \var_dump($a); \settype($a,"string"); \var_dump($a);"##, r##"int(5)
string(1) "5""##, 0);
}

#[test]
fn a1() {
    check(r##"var_dump(assert(true));"##, r##"bool(true)"##, 0);
}

#[test]
fn a2() {
    check(r##"try { assert(false); } catch (AssertionError $e) { echo $e->getMessage(); }"##, r##"assert(false)"##, 0);
}

#[test]
fn a3() {
    check(r##"try { assert(1 > 2, "msg"); } catch (AssertionError $e) { echo $e->getMessage(); }"##, r##"msg"##, 0);
}

#[test]
fn a4() {
    check(r##"function f(){ echo "f"; return false; } ini_set("zend.assertions", 0); var_dump(assert(f())); ini_set("zend.assertions", 1); try { assert(f()); } catch (AssertionError $e) { echo "E"; }"##, r##"bool(true)
fE"##, 0);
}

#[test]
fn a5() {
    check(r##"var_dump(ini_get("zend.assertions") !== false);"##, r##"bool(true)"##, 0);
}

#[test]
fn a6() {
    check(r##"var_dump(ini_set("zend.assertions", -1)); var_dump(ini_set("zend.assertions", 0), ini_set("zend.assertions", 0));"##, r##"Warning: zend.assertions may be completely enabled or disabled only in php.ini in Command line code on line 1
bool(false)
string(1) "1"
string(1) "0""##, 0);
}

#[test]
fn a7() {
    check(r##"$f = "assert"; var_dump($f(true));"##, r##"bool(true)"##, 0);
}

#[test]
fn a8() {
    check(r##"var_dump(call_user_func("assert", true));"##, r##"bool(true)"##, 0);
}

#[test]
fn a9() {
    check(r##"namespace N; try { assert(false, new \RuntimeException("x")); } catch (\RuntimeException $e) { echo "R"; }"##, r##"R"##, 0);
}

#[test]
fn a10() {
    check(r##"class A { function m(){ return assert($this instanceof A); } } var_dump((new A)->m());"##, r##"bool(true)"##, 0);
}

#[test]
fn a11() {
    check(r##"var_dump(assert(...)(true));"##, r##"bool(true)"##, 0);
}

#[test]
fn a12() {
    check(r##"try { assert(false); } catch (AssertionError $e) { echo $e->getLine(), $e->getTraceAsString(); }"##, r##"1#0 Command line code(1): assert(false, 'assert(false)')
#1 {main}"##, 0);
}

#[test]
fn h1() {
    check(r##"echo "a"; __halt_compiler(); echo "b";"##, r##"a"##, 0);
}

#[test]
fn h3() {
    check(r##"try { var_dump(__COMPILER_HALT_OFFSET__); } catch (Error $e) { echo $e->getMessage(); }"##, r##"Undefined constant "__COMPILER_HALT_OFFSET__""##, 0);
}

#[test]
fn h5() {
    check(r##"var_dump(defined("__COMPILER_HALT_OFFSET__")); __halt_compiler();"##, r##"bool(false)"##, 0);
}

#[test]
fn h7() {
    check(r##"$s = "__halt_compiler();"; echo $s, "\n"; echo "still";"##, r##"__halt_compiler();
still"##, 0);
}

#[test]
fn h8() {
    check(r##"// __halt_compiler();
echo "runs";"##, r##"runs"##, 0);
}

#[test]
fn t1() {
    check(r##"trait T {} var_dump(class_exists("T"), trait_exists("T"), interface_exists("T"));"##, r##"bool(false)
bool(true)
bool(false)"##, 0);
}

#[test]
fn t2() {
    check(r##"trait T {} try { new T; } catch (Error $e) { echo $e->getMessage(); }"##, r##"Cannot instantiate trait T"##, 0);
}

#[test]
fn t3() {
    check(r##"trait T {} $n="T"; try { new $n; } catch (Error $e) { echo $e->getMessage(); }"##, r##"Cannot instantiate trait T"##, 0);
}

#[test]
fn t4() {
    check(r##"trait T { const A = 1; } try { echo constant("T::A"); } catch (Error $e) { echo $e->getMessage(); }"##, r##"Cannot access trait constant T::A directly"##, 0);
}

#[test]
fn t5() {
    check(r##"trait T {} class C extends T {}"##, r##"Fatal error: Class C cannot extend trait T in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn t6() {
    check(r##"trait T {} function f(T $x){} try { f(new stdClass); } catch (TypeError $e) { echo $e->getMessage(); }"##, r##"f(): Argument #1 ($x) must be of type T, stdClass given, called in Command line code on line 1"##, 0);
}

#[test]
fn t7() {
    check(r##"trait T {} var_dump((new stdClass) instanceof T);"##, r##"bool(false)"##, 0);
}

#[test]
fn t8() {
    check(r##"try { new Nope; } catch (Error $e) { echo $e->getMessage(); }"##, r##"Class "Nope" not found"##, 0);
}

#[test]
fn t9() {
    check(r##"class C extends Nope {}"##, r##"Fatal error: Uncaught Error: Class "Nope" not found in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn t10() {
    check(r##"try { echo constant("Nope::A"); } catch (Error $e) { echo $e->getMessage(); }"##, r##"Class "Nope" not found"##, 0);
}

#[test]
fn t11() {
    check(r##"class G extends Generator {}"##, r##"Fatal error: Class G cannot extend final class Generator in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn t12() {
    check(r##"class G extends Closure {}"##, r##"Fatal error: Class G cannot extend final class Closure in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn t13() {
    check(r##"trait T {} try { $r = new ReflectionClass("T"); var_dump($r->isTrait()); $r->newInstance(); } catch (Throwable $e) { echo get_class($e), ":", $e->getMessage(); }"##, r##"bool(true)
Error:Cannot instantiate trait T"##, 0);
}

#[test]
fn t14() {
    check(r##"trait T {} interface I extends T {}"##, r##"Fatal error: I cannot implement T - it is not an interface in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn t15() {
    check(r##"trait T {} class C implements T {}"##, r##"Fatal error: C cannot implement T - it is not an interface in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn pe1() {
    check(r##"echo $a = 1 2;"##, r##"Parse error: syntax error, unexpected integer "2", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pe2() {
    check(r##"echo 1 ? 2 : 3 4;"##, r##"Parse error: syntax error, unexpected integer "4", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pe3() {
    check(r##"echo -1 2;"##, r##"Parse error: syntax error, unexpected integer "2", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pe4() {
    check(r##"echo (1) 2;"##, r##"Parse error: syntax error, unexpected integer "2", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pe5() {
    check(r##"echo f() 2;"##, r##"Parse error: syntax error, unexpected integer "2", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pe9() {
    check(r##"echo 1, 2 3;"##, r##"Parse error: syntax error, unexpected integer "3", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pe11() {
    check(r##"const A = 1, B = 2 3;"##, r##"Parse error: syntax error, unexpected integer "3", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pe12() {
    check(r##"const A = [1] 2;"##, r##"Parse error: syntax error, unexpected integer "2", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pe13() {
    check(r##"global $a, $b $c;"##, r##"Parse error: syntax error, unexpected variable "$c", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pe14() {
    check(r##"static $a = 1, $b = 2 3;"##, r##"Parse error: syntax error, unexpected integer "3", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pe15() {
    check(r##"class A { public $a, $b $c; }"##, r##"Parse error: syntax error, unexpected variable "$c", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pk1() {
    check(r##"if ($a) f(1 2);"##, r##"Parse error: syntax error, unexpected integer "2", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pk2() {
    check(r##"if (1) (1 2);"##, r##"Parse error: syntax error, unexpected integer "2" in Command line code on line 1"##, 255);
}

#[test]
fn pk3() {
    check(r##"$a[0] (1 2);"##, r##"Parse error: syntax error, unexpected integer "2", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pk4() {
    check(r##"f(1,,2) + (3 4);"##, r##"Parse error: syntax error, unexpected token ",", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pk5() {
    check(r##"$a = array(1 2);"##, r##"Parse error: syntax error, unexpected integer "2", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pk6() {
    check(r##"f($a, $b $c);"##, r##"Parse error: syntax error, unexpected variable "$c", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pk7() {
    check(r##"f(1, 2,, 3);"##, r##"Parse error: syntax error, unexpected token ",", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pk8() {
    check(r##"function f() { return g(1 2); }"##, r##"Parse error: syntax error, unexpected integer "2", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pk9() {
    check(r##"class A { function f($a $b) {} }"##, r##"Parse error: syntax error, unexpected variable "$b", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pk10() {
    check(r##"class A { function f($a,, $b) {} }"##, r##"Parse error: syntax error, unexpected token ",", expecting variable in Command line code on line 1"##, 255);
}

#[test]
fn pk11() {
    check(r##"$f = function($a $b) {};"##, r##"Parse error: syntax error, unexpected variable "$b", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pk12() {
    check(r##"$f = fn($a $b) => 1;"##, r##"Parse error: syntax error, unexpected variable "$b", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pk13() {
    check(r##"isset($a, ;"##, r##"Parse error: syntax error, unexpected token ";", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pk14() {
    check(r##"unset($a, ;"##, r##"Parse error: syntax error, unexpected token ";", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pk15() {
    check(r##"$a = [1, 2, ;"##, r##"Parse error: syntax error, unexpected token ";", expecting "]" in Command line code on line 1"##, 255);
}

#[test]
fn pk16() {
    check(r##"$a = [[1, ;"##, r##"Parse error: syntax error, unexpected token ";", expecting "]" in Command line code on line 1"##, 255);
}

#[test]
fn pk17() {
    check(r##"f([1, ;"##, r##"Parse error: syntax error, unexpected token ";", expecting "]" in Command line code on line 1"##, 255);
}

#[test]
fn pk18() {
    check(r##"[$a, ;"##, r##"Parse error: syntax error, unexpected token ";", expecting "]" in Command line code on line 1"##, 255);
}

#[test]
fn pk19() {
    check(r##"list($a,, ;"##, r##"Parse error: syntax error, unexpected token ";", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pk20() {
    check(r##"f(1, 2 3)[0];"##, r##"Parse error: syntax error, unexpected integer "3", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pk21() {
    check(r##"$o->list(1 2);"##, r##"Parse error: syntax error, unexpected integer "2", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pk22() {
    check(r##"A::class(1 2);"##, r##"Parse error: syntax error, unexpected integer "2", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pk24() {
    check(r##"exit(1,,2);"##, r##"Parse error: syntax error, unexpected token ",", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pk25() {
    check(r##"new A(1, ;"##, r##"Parse error: syntax error, unexpected token ";", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pk26() {
    check(r##"const true = 1;"##, r##"Fatal error: Cannot redeclare constant 'true' in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn pk28() {
    check(r##"const from = 1; echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn pk29() {
    check(r##"class static {}"##, r##"Parse error: syntax error, unexpected token "static", expecting identifier in Command line code on line 1"##, 255);
}

#[test]
fn pk30() {
    check(r##"interface static {}"##, r##"Parse error: syntax error, unexpected token "static", expecting identifier in Command line code on line 1"##, 255);
}

#[test]
fn pk31() {
    check(r##"trait static {}"##, r##"Parse error: syntax error, unexpected token "static", expecting identifier in Command line code on line 1"##, 255);
}

#[test]
fn pk32() {
    check(r##"class echo {}"##, r##"Parse error: syntax error, unexpected token "echo", expecting identifier in Command line code on line 1"##, 255);
}

#[test]
fn pk33() {
    check(r##"enum die {}"##, r##"Parse error: syntax error, unexpected token "exit", expecting identifier in Command line code on line 1"##, 255);
}

#[test]
fn pk34() {
    check(r##"function namespace() {}"##, r##"Parse error: syntax error, unexpected token "namespace", expecting "(" in Command line code on line 1"##, 255);
}

#[test]
fn pk35() {
    check(r##"const private = 1;"##, r##"Parse error: syntax error, unexpected token "private", expecting identifier in Command line code on line 1"##, 255);
}

#[test]
fn pk36() {
    check(r##"function isset() {}"##, r##"Parse error: syntax error, unexpected token "isset", expecting "(" in Command line code on line 1"##, 255);
}

#[test]
fn pk37() {
    check(r##"function exit() {}
const die = 1;"##, r##"Parse error: syntax error, unexpected token "exit", expecting "(" in Command line code on line 1"##, 255);
}

#[test]
fn pt1() {
    check(r##"f(1,,2);"##, r##"Parse error: syntax error, unexpected token ",", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pt2() {
    check(r##"f(1,,);"##, r##"Parse error: syntax error, unexpected token ",", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pt3() {
    check(r##"f(,1);"##, r##"Parse error: syntax error, unexpected token "," in Command line code on line 1"##, 255);
}

#[test]
fn pt4() {
    check(r##"f(1, ;"##, r##"Parse error: syntax error, unexpected token ";", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pt5() {
    check(r##"f(1, /);"##, r##"Parse error: syntax error, unexpected token "/", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pt6() {
    check(r##"f(1, =>);"##, r##"Parse error: syntax error, unexpected token "=>", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pt7() {
    check(r##"$o->m(1,,2);"##, r##"Parse error: syntax error, unexpected token ",", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pt8() {
    check(r##"A::m(1,,2);"##, r##"Parse error: syntax error, unexpected token ",", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pt9() {
    check(r##"new A(1,,2);"##, r##"Parse error: syntax error, unexpected token ",", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pt10() {
    check(r##"$f(1,,2);"##, r##"Parse error: syntax error, unexpected token ",", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pt11() {
    check(r##"function f($a,,$b) {}"##, r##"Parse error: syntax error, unexpected token ",", expecting variable in Command line code on line 1"##, 255);
}

#[test]
fn pt12() {
    check(r##"isset($a,,$b);"##, r##"Parse error: syntax error, unexpected token ",", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pt13() {
    check(r##"unset($a,,$b);"##, r##"Parse error: syntax error, unexpected token ",", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pt14() {
    check(r##"array(1,,2);"##, r##"Fatal error: Cannot use empty array elements in arrays in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn pt15() {
    check(r##"$f = function() use ($a,,$b) {};"##, r##"Parse error: syntax error, unexpected token ",", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pt16() {
    check(r##"echo 1,,2;"##, r##"Parse error: syntax error, unexpected token "," in Command line code on line 1"##, 255);
}

#[test]
fn pt17() {
    check(r##"$a = [1, foreach];"##, r##"Parse error: syntax error, unexpected token "foreach", expecting "]" in Command line code on line 1"##, 255);
}

#[test]
fn pt18() {
    check(r##"$a = [1, ;"##, r##"Parse error: syntax error, unexpected token ";", expecting "]" in Command line code on line 1"##, 255);
}

#[test]
fn pt19() {
    check(r##"$a = [1, )];"##, r##"Parse error: Unclosed '[' does not match ')' in Command line code on line 1"##, 255);
}

#[test]
fn pt20() {
    check(r##"$a = [1, =>];"##, r##"Parse error: syntax error, unexpected token "=>", expecting "]" in Command line code on line 1"##, 255);
}

#[test]
fn pt21() {
    check(r##"use A\{B,,C};"##, r##"Parse error: syntax error, unexpected token ",", expecting "}" in Command line code on line 1"##, 255);
}

#[test]
fn pt22() {
    check(r##"use A\{B, ;"##, r##"Parse error: syntax error, unexpected token ";", expecting "}" in Command line code on line 1"##, 255);
}

#[test]
fn pt23() {
    check(r##"use A\{,B};"##, r##"Parse error: syntax error, unexpected token ",", expecting identifier or namespaced name or "function" or "const" in Command line code on line 1"##, 255);
}

#[test]
fn pt24() {
    check(r##"use function A\{,b};"##, r##"Parse error: syntax error, unexpected token ",", expecting identifier or namespaced name in Command line code on line 1"##, 255);
}

#[test]
fn pt25() {
    check(r##"use const A\{,B};"##, r##"Parse error: syntax error, unexpected token ",", expecting identifier or namespaced name in Command line code on line 1"##, 255);
}

#[test]
fn pt26() {
    check(r##"use function A\{b,,c};"##, r##"Parse error: syntax error, unexpected token ",", expecting "}" in Command line code on line 1"##, 255);
}

#[test]
fn pt27() {
    check(r##"use A\{function b,,c};"##, r##"Parse error: syntax error, unexpected token ",", expecting "}" in Command line code on line 1"##, 255);
}

#[test]
fn pt28() {
    check(r##"use A\{B,};
use A\{B,,};"##, r##"Parse error: syntax error, unexpected token ",", expecting "}" in Command line code on line 2"##, 255);
}

#[test]
fn pt29() {
    check(r##"use A\{};"##, r##"Parse error: syntax error, unexpected token "}", expecting identifier or namespaced name or "function" or "const" in Command line code on line 1"##, 255);
}

#[test]
fn pu1() {
    check(r##"f(1 2);"##, r##"Parse error: syntax error, unexpected integer "2", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pu2() {
    check(r##"f($a $b);"##, r##"Parse error: syntax error, unexpected variable "$b", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pu3() {
    check(r##"f($a{0});"##, r##"Parse error: syntax error, unexpected token "{", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pu4() {
    check(r##"f(1 ;"##, r##"Parse error: syntax error, unexpected token ";", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pu5() {
    check(r##"f("a" "b");"##, r##"Parse error: syntax error, unexpected double-quoted string "b", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pu6() {
    check(r##"f($a b);"##, r##"Parse error: syntax error, unexpected identifier "b", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pu7() {
    check(r##"f(1 => 2);"##, r##"Parse error: syntax error, unexpected token "=>", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pu8() {
    check(r##"f(a: 1 2);"##, r##"Parse error: syntax error, unexpected integer "2", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pu9() {
    check(r##"f(...$a $b);"##, r##"Parse error: syntax error, unexpected variable "$b", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pu10() {
    check(r##"f($a, 1 /);"##, r##"Parse error: syntax error, unexpected token ")" in Command line code on line 1"##, 255);
}

#[test]
fn pu11() {
    check(r##"f(1 + ;"##, r##"Parse error: syntax error, unexpected token ";" in Command line code on line 1"##, 255);
}

#[test]
fn pu12() {
    check(r##"f(g(1 2));"##, r##"Parse error: syntax error, unexpected integer "2", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pu13() {
    check(r##"f((1 2));"##, r##"Parse error: syntax error, unexpected integer "2" in Command line code on line 1"##, 255);
}

#[test]
fn pu14() {
    check(r##"f([1 2]);"##, r##"Parse error: syntax error, unexpected integer "2", expecting "]" in Command line code on line 1"##, 255);
}

#[test]
fn pu15() {
    check(r##"$o->m(1 2);"##, r##"Parse error: syntax error, unexpected integer "2", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pu16() {
    check(r##"$o?->m(1 2);"##, r##"Parse error: syntax error, unexpected integer "2", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pu17() {
    check(r##"A::m(1 2);"##, r##"Parse error: syntax error, unexpected integer "2", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pu18() {
    check(r##"new A(1 2);"##, r##"Parse error: syntax error, unexpected integer "2", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pu19() {
    check(r##"$f(1 2);"##, r##"Parse error: syntax error, unexpected integer "2", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pu21() {
    check(r##"$a[0](1 2);"##, r##"Parse error: syntax error, unexpected integer "2", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pu23() {
    check(r##"static::m(1 2);"##, r##"Parse error: syntax error, unexpected integer "2", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pu24() {
    check(r##"new class(1 2) {};"##, r##"Parse error: syntax error, unexpected integer "2", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pu25() {
    check(r##"exit(1 2);"##, r##"Parse error: syntax error, unexpected integer "2", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pu26() {
    check(r##"empty($a $b);"##, r##"Parse error: syntax error, unexpected variable "$b" in Command line code on line 1"##, 255);
}

#[test]
fn pu27() {
    check(r##"print(1 2);"##, r##"Parse error: syntax error, unexpected integer "2" in Command line code on line 1"##, 255);
}

#[test]
fn pu28() {
    check(r##"f(function() {} 2);"##, r##"Parse error: syntax error, unexpected integer "2", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pu29() {
    check(r##"f(1 }"##, r##"Parse error: Unclosed '(' does not match '}' in Command line code on line 1"##, 255);
}

#[test]
fn pu30() {
    check(r##"f(new A 2);"##, r##"Parse error: syntax error, unexpected integer "2", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pu31() {
    check(r##"#[A(1 2)] class B {}"##, r##"Parse error: syntax error, unexpected integer "2", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pu32() {
    check(r##"f(1 2"##, r##"Parse error: syntax error, unexpected integer "2", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pu33() {
    check(r##"f($a = 1 2);"##, r##"Parse error: syntax error, unexpected integer "2", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pu34() {
    check(r##"f(1 ? 2 : 3 4);"##, r##"Parse error: syntax error, unexpected integer "4", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pu35() {
    check(r##"f(fn() => 1 2);"##, r##"Parse error: syntax error, unexpected integer "2", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pu36() {
    check(r##"f(yield 2);"##, r##"Fatal error: The "yield" expression can only be used inside a function in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn pu37() {
    check(r##"f(1 as);"##, r##"Parse error: syntax error, unexpected token "as", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pu39() {
    check(r##"f($a->b c);"##, r##"Parse error: syntax error, unexpected identifier "c", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pu40() {
    check(r##"f(A::B C);"##, r##"Parse error: syntax error, unexpected identifier "C", expecting ")" in Command line code on line 1"##, 255);
}

#[test]
fn pm1() {
    check(r##"trait T extends A {}"##, r##"Parse error: syntax error, unexpected token "extends", expecting "{" in Command line code on line 1"##, 255);
}

#[test]
fn pm2() {
    check(r##"abstract enum E {}"##, r##"Parse error: syntax error, unexpected token "enum", expecting "abstract" or "final" or "readonly" or "class" in Command line code on line 1"##, 255);
}

#[test]
fn pm3() {
    check(r##"final enum E {}"##, r##"Parse error: syntax error, unexpected token "enum", expecting "abstract" or "final" or "readonly" or "class" in Command line code on line 1"##, 255);
}

#[test]
fn pm4() {
    check(r##"final interface I {}"##, r##"Parse error: syntax error, unexpected token "interface", expecting "abstract" or "final" or "readonly" or "class" in Command line code on line 1"##, 255);
}

#[test]
fn pm5() {
    check(r##"abstract trait T {}"##, r##"Parse error: syntax error, unexpected token "trait", expecting "abstract" or "final" or "readonly" or "class" in Command line code on line 1"##, 255);
}

#[test]
fn pm6() {
    check(r##"readonly final interface I {}"##, r##"Parse error: syntax error, unexpected token "interface", expecting "abstract" or "final" or "readonly" or "class" in Command line code on line 1"##, 255);
}

#[test]
fn pm7() {
    check(r##"class A implements I extends B {}"##, r##"Parse error: syntax error, unexpected token "extends", expecting "{" in Command line code on line 1"##, 255);
}

#[test]
fn pm8() {
    check(r##"interface I extends J implements K {}"##, r##"Parse error: syntax error, unexpected token "implements", expecting "{" in Command line code on line 1"##, 255);
}

#[test]
fn pm9() {
    check(r##"enum E: int extends A {}"##, r##"Parse error: syntax error, unexpected token "extends", expecting "{" in Command line code on line 1"##, 255);
}

#[test]
fn pm10() {
    check(r##"class A extends B extends C {}"##, r##"Parse error: syntax error, unexpected token "extends", expecting "{" in Command line code on line 1"##, 255);
}

#[test]
fn pm12() {
    check(r##"class A B {}"##, r##"Parse error: syntax error, unexpected identifier "B", expecting "{" in Command line code on line 1"##, 255);
}

#[test]
fn pm13() {
    check(r##"trait T 1 {}"##, r##"Parse error: syntax error, unexpected integer "1", expecting "{" in Command line code on line 1"##, 255);
}

#[test]
fn pm14() {
    check(r##"interface I ; {}"##, r##"Parse error: syntax error, unexpected token ";", expecting "{" in Command line code on line 1"##, 255);
}

#[test]
fn pd1() {
    check(r##"global $a->b;"##, r##"Parse error: syntax error, unexpected token "->", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pd2() {
    check(r##"global $a $b;"##, r##"Parse error: syntax error, unexpected variable "$b", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pd3() {
    check(r##"static $a $b;"##, r##"Parse error: syntax error, unexpected variable "$b", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pd4() {
    check(r##"const A = 1 2;"##, r##"Parse error: syntax error, unexpected integer "2", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pd5() {
    check(r##"class A { const X = 1 2; }"##, r##"Parse error: syntax error, unexpected integer "2", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pd6() {
    check(r##"class A { public $a = 1 2; }"##, r##"Parse error: syntax error, unexpected integer "2", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pd7() {
    check(r##"echo 1 2;"##, r##"Parse error: syntax error, unexpected integer "2", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pd8() {
    check(r##"global $a = 1;"##, r##"Parse error: syntax error, unexpected token "=", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pd9() {
    check(r##"static $a = 1 {;"##, r##"Parse error: syntax error, unexpected token "{", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pd10() {
    check(r##"const A = B{0};"##, r##"Parse error: syntax error, unexpected token "{", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pd12() {
    check(r##"global $a[0];"##, r##"Parse error: syntax error, unexpected token "[", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pd13() {
    check(r##"static $a->b;"##, r##"Parse error: syntax error, unexpected token "->", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pd14() {
    check(r##"echo $a{0};"##, r##"Parse error: syntax error, unexpected token "{", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pd15() {
    check(r##"print 1 2;"##, r##"Parse error: syntax error, unexpected integer "2" in Command line code on line 1"##, 255);
}

#[test]
fn pd16() {
    check(r##"return 1 2;"##, r##"Parse error: syntax error, unexpected integer "2", expecting ";" in Command line code on line 1"##, 255);
}

#[test]
fn pd17() {
    check(r##"$a = 1 2;"##, r##"Parse error: syntax error, unexpected integer "2" in Command line code on line 1"##, 255);
}

#[test]
fn pd18() {
    check(r##"const A = "a"{0};"##, r##"Parse error: syntax error, unexpected token "{", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pd19() {
    check(r##"static $a = [1]{0};"##, r##"Parse error: syntax error, unexpected token "{", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pd20() {
    check(r##"class A { const B = C{0}; }"##, r##"Parse error: syntax error, unexpected token "{", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pe6() {
    check(r##"echo $a[0] 2;"##, r##"Parse error: syntax error, unexpected integer "2", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pe7() {
    check(r##"echo new A 2;"##, r##"Parse error: syntax error, unexpected integer "2", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pe8() {
    check(r##"echo "a" . "b" 2;"##, r##"Parse error: syntax error, unexpected integer "2", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pe16() {
    check(r##"class A { static $a = 1 2; }"##, r##"Parse error: syntax error, unexpected integer "2", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pe17() {
    check(r##"class A { var $a 1; }"##, r##"Parse error: syntax error, unexpected integer "1", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pe18() {
    check(r##"class A { public const X = 1 2; }"##, r##"Parse error: syntax error, unexpected integer "2", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pe19() {
    check(r##"class A { final const X = 1 2; }"##, r##"Parse error: syntax error, unexpected integer "2", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pe20() {
    check(r##"static::$a = 1 2;"##, r##"Parse error: syntax error, unexpected integer "2" in Command line code on line 1"##, 255);
}

#[test]
fn pe21() {
    check(r##"static fn() => 1 2;"##, r##"Parse error: syntax error, unexpected integer "2" in Command line code on line 1"##, 255);
}

#[test]
fn pe22() {
    check(r##"function f() { static $a = 1 2; }"##, r##"Parse error: syntax error, unexpected integer "2", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pe23() {
    check(r##"function f() { echo 1 2; }"##, r##"Parse error: syntax error, unexpected integer "2", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pe26() {
    check(r##"echo 1 2 ?>"##, r##"Parse error: syntax error, unexpected integer "2", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pe27() {
    check(r##"class A { public function f() { global $a $b; } }"##, r##"Parse error: syntax error, unexpected variable "$b", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pe29() {
    check(r##"enum E { const X = 1 2; }"##, r##"Parse error: syntax error, unexpected integer "2", expecting "," or ";" in Command line code on line 1"##, 255);
}

#[test]
fn pe30() {
    check(r##"echo <<<X
a
X 2;"##, r##"Parse error: syntax error, unexpected integer "2", expecting "," or ";" in Command line code on line 3"##, 255);
}

#[test]
fn pg1() {
    check(r##"use A\{B,, C};"##, r##"Parse error: syntax error, unexpected token ",", expecting "}" in Command line code on line 1"##, 255);
}

#[test]
fn pg2() {
    check(r##"use A\{ ,B};"##, r##"Parse error: syntax error, unexpected token ",", expecting identifier or namespaced name or "function" or "const" in Command line code on line 1"##, 255);
}

#[test]
fn pg3() {
    check(r##"use function A\B\{ , c};"##, r##"Parse error: syntax error, unexpected token ",", expecting identifier or namespaced name in Command line code on line 1"##, 255);
}

#[test]
fn pg4() {
    check(r##"class A { use T { , } }"##, r##"Parse error: syntax error, unexpected token "," in Command line code on line 1"##, 255);
}

#[test]
fn pg6() {
    check(r##"use A\{B as C,, D};"##, r##"Parse error: syntax error, unexpected token ",", expecting "}" in Command line code on line 1"##, 255);
}

#[test]
fn pg7() {
    check(r##"use A\{const B,,};"##, r##"Parse error: syntax error, unexpected token ",", expecting "}" in Command line code on line 1"##, 255);
}

#[test]
fn pg8() {
    check(r##"namespace N; use A\{,};"##, r##"Parse error: syntax error, unexpected token ",", expecting identifier or namespaced name or "function" or "const" in Command line code on line 1"##, 255);
}
