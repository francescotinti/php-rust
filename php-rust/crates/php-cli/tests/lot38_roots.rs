//! S-195, lot 38: string arguments in traces follow zend.exception_string_param_max_len, ++/-- past the int range of a typed property, a constant default judged by the parameter type, parent hook call without a parent, ignore_repeated_errors
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn trace_len() {
    check(r##"function f($a){ return (new Exception("e"))->getTraceAsString(); } echo f("abcdefghijklmnopqrstuvwxyz"),"\n"; var_dump(ini_get("zend.exception_string_param_max_len"), ini_set("zend.exception_string_param_max_len", 20)); echo f("abcdefghijklmnopqrstuvwxyz"),"\n"; var_dump(ini_set("zend.exception_string_param_max_len", "abc"), ini_get("zend.exception_string_param_max_len")); echo f("abcdefghijklmnopqrstuvwxyz"),"\n"; try { echo match("abcdefghijklmnopqrstuvwxyz") { 1 => 2 }; } catch (Error $e) { echo $e->getMessage(),"\n"; } ini_restore("zend.exception_string_param_max_len"); echo f("abcdefghijklmnopqrstuvwxyz"),"\n";"##, r##"#0 Command line code(1): f('abcdefghijklmno...')
#1 {main}
string(2) "15"
string(2) "15"
#0 Command line code(1): f('abcdefghijklmnopqrst...')
#1 {main}
string(2) "20"
string(3) "abc"
#0 Command line code(1): f('...')
#1 {main}
Unhandled match case of type string
#0 Command line code(1): f('abcdefghijklmno...')
#1 {main}"##, 0);
}

#[test]
fn incdec_range() {
    check(r##"class P { public float $f = 1.5; public int $i = 5; public $u = PHP_INT_MAX; public ?int $z = null; public mixed $m = PHP_INT_MAX; public int|float|null $w = PHP_INT_MIN; public static float $sf = 1.0; public static int|float $sw = PHP_INT_MAX; public static $su = PHP_INT_MAX; } $p=new P; var_dump(++$p->f, $p->i++, ++$p->i, --$p->i, ++$p->u, ++$p->z, ++$p->m, --$p->w, ++P::$sf, ++P::$sw, ++P::$su, P::$sf--); $q=new P; $q->i = PHP_INT_MAX - 1; var_dump(++$q->i); try { $q->i++; } catch (TypeError $e) { echo $e->getMessage(),"\n"; } var_dump($q->i); class C2 extends P { } $c=new C2; $c->i=PHP_INT_MIN; try { $c->i--; } catch (TypeError $e) { echo $e->getMessage(),"\n"; }"##, r##"float(2.5)
int(5)
int(7)
int(6)
float(9.223372036854776E+18)
int(1)
float(9.223372036854776E+18)
float(-9.223372036854776E+18)
float(2)
float(9.223372036854776E+18)
float(9.223372036854776E+18)
float(2)
int(9223372036854775807)
Cannot increment property P::$i of type int past its maximal value
int(9223372036854775807)
Cannot decrement property P::$i of type int past its minimal value"##, 0);
}

#[test]
fn incdec_msgs() {
    check(r##"class Foo { public int $bar = PHP_INT_MAX; public int $lo = PHP_INT_MIN; public ?int $n = PHP_INT_MAX; public int|string $u = PHP_INT_MAX; public int|float $w = PHP_INT_MAX; public static int $s = PHP_INT_MAX; } $f=new Foo; foreach([fn()=>++$f->bar, fn()=>$f->bar++, fn()=>--$f->lo, fn()=>$f->lo--, fn()=>++$f->n, fn()=>++$f->u, fn()=>++$f->w, fn()=>++Foo::$s, fn()=>Foo::$s--, fn()=>$f->bar+=1] as $c){ try { var_dump($c()); } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } } var_dump($f->w);"##, r##"TypeError: Cannot increment property Foo::$bar of type int past its maximal value
TypeError: Cannot increment property Foo::$bar of type int past its maximal value
TypeError: Cannot decrement property Foo::$lo of type int past its minimal value
TypeError: Cannot decrement property Foo::$lo of type int past its minimal value
TypeError: Cannot increment property Foo::$n of type ?int past its maximal value
TypeError: Cannot increment property Foo::$u of type string|int past its maximal value
float(9.223372036854776E+18)
TypeError: Cannot increment property Foo::$s of type int past its maximal value
int(9223372036854775807)
TypeError: Cannot assign float to property Foo::$bar of type int
float(9.223372036854776E+18)"##, 0);
}

#[test]
fn default_const() {
    check(r##"const NV=null; const SV="s"; const IV=5; const FV=1.5; function a(int $a = NV){ return $a; } function b(int $a = SV){ return $a; } function c(float $a = IV){ return $a; } function d(?int $a = NV){ return $a; } function e(string $a = IV){ return $a; } function g(int $a = FV){ return $a; } class K{ const C=null; function m(int $a = self::C){ return $a; } } foreach(["a","b","c","d","e","g"] as $fn){ try { var_dump($fn()); } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } } try { var_dump((new K)->m()); } catch (Error $e) { echo $e->getMessage(),"\n"; }"##, r##"TypeError: a(): Argument #1 ($a) must be of type int, null given, called in Command line code on line 1
TypeError: b(): Argument #1 ($a) must be of type int, string given, called in Command line code on line 1
float(5)
NULL
string(1) "5"

Deprecated: Implicit conversion from float 1.5 to int loses precision in Command line code on line 1
int(1)
K::m(): Argument #1 ($a) must be of type int, null given, called in Command line code on line 1"##, 0);
}

#[test]
fn default_ok() {
    check(r##"function a(int $a = null){ return $a; } function b(?int $a = null, float $f = 1, string $s = "x", int|string $u = 5, array $r = [], ?K $k = null, bool $b = false, int ...$rest){ return [$a,$f,$s,$u,$r,$k,$b]; } var_dump(a(), b()); const Z=0; const T=true; const A=[1]; function c(float $f = Z, bool $b = Z, string $s = T, int $i = T, ?string $n = Z, array $r = A, iterable $it = A, mixed $m = Z, int|null $q = Z){ return func_get_args() ?: [$f,$b,$s,$i,$n,$r,$it,$m,$q]; } var_dump(c()); class K { const D = "7"; static function m(int $x = self::D, float $y = PHP_INT_MAX, int $z = PHP_INT_SIZE){ return [$x,$y,$z]; } } var_dump(K::m()); $cl = function(int $a = Z) { return $a; }; var_dump($cl()); $ar = fn(string $s = Z) => $s; var_dump($ar());"##, r##"Deprecated: a(): Implicitly marking parameter $a as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 1
NULL
array(7) {
  [0]=>
  NULL
  [1]=>
  float(1)
  [2]=>
  string(1) "x"
  [3]=>
  int(5)
  [4]=>
  array(0) {
  }
  [5]=>
  NULL
  [6]=>
  bool(false)
}
array(9) {
  [0]=>
  float(0)
  [1]=>
  bool(false)
  [2]=>
  string(1) "1"
  [3]=>
  int(1)
  [4]=>
  string(1) "0"
  [5]=>
  array(1) {
    [0]=>
    int(1)
  }
  [6]=>
  array(1) {
    [0]=>
    int(1)
  }
  [7]=>
  int(0)
  [8]=>
  int(0)
}
array(3) {
  [0]=>
  int(7)
  [1]=>
  float(9.223372036854776E+18)
  [2]=>
  int(8)
}
int(0)
string(1) "0""##, 0);
}

#[test]
fn default_strict() {
    check(r##"declare(strict_types=1); const Z=0; const S="s"; function a(float $f = Z){ return $f; } function b(string $s = Z){ return $s; } function c(int $i = S){ return $i; } foreach(["a","b","c"] as $fn){ try { var_dump($fn()); } catch (Error $e) { echo get_class($e),": ",preg_replace("/, called.*/","",$e->getMessage()),"\n"; } }"##, r##"float(0)
TypeError: b(): Argument #1 ($s) must be of type string, int given
TypeError: c(): Argument #1 ($i) must be of type int, string given"##, 0);
}

#[test]
fn hook_parent() {
    check(r##"class Foo { public $prop { get => parent::$prop::get(); } } $foo = new Foo(); try { var_dump($foo->prop); } catch (Error $e) { echo $e->getMessage(), "\n"; } trait T { function m(){ return parent::m(); } } class U { use T; } try { (new U)->m(); } catch (Error $e) { echo $e->getMessage(), "\n"; }"##, r##"Cannot use "parent" when current class scope has no parent
Cannot access "parent" when current class scope has no parent"##, 0);
}

#[test]
fn repeated() {
    check(r##"echo $u; echo $u; ini_set("ignore_repeated_errors","1"); echo $u; echo $u; function f(){ echo $w; } f(); f(); echo $u; @trigger_error("q"); trigger_error("q"); trigger_error("q"); var_dump(error_get_last()["message"]); ini_set("ignore_repeated_source","1"); echo $w; f(); trigger_error("z");
trigger_error("z"); ini_set("ignore_repeated_errors","0"); trigger_error("z"); trigger_error("z");"##, r##"Warning: Undefined variable $u in Command line code on line 1

Warning: Undefined variable $u in Command line code on line 1

Warning: Undefined variable $w in Command line code on line 1

Warning: Undefined variable $u in Command line code on line 1
string(1) "q"

Warning: Undefined variable $w in Command line code on line 1

Notice: z in Command line code on line 1

Notice: z in Command line code on line 2

Notice: z in Command line code on line 2"##, 0);
}
