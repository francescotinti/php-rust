//! S-195, lot 53: ReflectionConstant export, unterminated comment, class-constant doc comments, #[Deprecated] hooks, object against string, anonymous classes in eval, `parent` types.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn reflection_constant_export() {
    check(r##"const A = 1; const B = 'str'; const C = 1.5; const D = true; const E = null; const F = [1, 2]; define('G', 5);
foreach (['A','B','C','D','E','F','G','E_ALL','PHP_INT_SIZE','E_USER_DEPRECATED'] as $n) { echo new ReflectionConstant($n); }
const OBJ = new stdClass; try { echo new ReflectionConstant('OBJ'); } catch (Error $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }"##, r##"Constant [ int A ] { 1 }
Constant [ string B ] { str }
Constant [ float C ] { 1.5 }
Constant [ bool D ] { 1 }
Constant [ null E ] {  }
Constant [ array F ] { Array }
Constant [ int G ] { 5 }
Constant [ <persistent> int E_ALL ] { 30719 }
Constant [ <persistent> int PHP_INT_SIZE ] { 8 }
Constant [ <persistent> int E_USER_DEPRECATED ] { 16384 }
Error: Object of class stdClass could not be converted to string"##, 0);
}

#[test]
fn unterminated_comment_message() {
    check(r##"foreach (["y&/*", "y&/**", "y&#", "y&//", "/* x", "\n\n1; /* open", "echo 1; /** doc", "\$a = 1 +\n\n /* x", "f(/* a */ 1, /* b", "\$a = '/*';", "\$a = 1 /* ok */ + 2;", "\$a = [1, /* open", "if (1) { /* open", "class A { /** open", "\$x = \"a/*\";", "1 /", "1 / *", "echo 1 /* fine */;", "y&\n/*\n"] as $src) { try { eval($src); echo "ok\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), ' @', $e->getLine(), "\n"; } }"##, r##"ParseError: Unterminated comment starting line 1 @1
ParseError: Unterminated comment starting line 1 @1
ParseError: syntax error, unexpected end of file @1
ParseError: syntax error, unexpected end of file @1
ParseError: Unterminated comment starting line 1 @1
ParseError: Unterminated comment starting line 3 @3
ParseError: Unterminated comment starting line 1 @1
ParseError: Unterminated comment starting line 3 @3
ParseError: Unterminated comment starting line 1 @1
ok
ok
ParseError: Unterminated comment starting line 1 @1
ParseError: Unterminated comment starting line 1 @1
ParseError: Unterminated comment starting line 1 @1
ok
ParseError: syntax error, unexpected end of file @1
ParseError: syntax error, unexpected token "*" @1
1ok
ParseError: Unterminated comment starting line 2 @2"##, 0);
}

#[test]
fn class_constant_doc_comment() {
    check(r##"trait T { /** DocT */ const A = 1; }
class C { use T; /** DocC */ const B = 2; const N = 3; /** two */ const X = 1, Y = 2; /** DocP */ protected const P = 1; }
interface I { /** DocI */ const K = 1; } enum E { /** DocCase */ case One; /** DocEK */ const Z = 1; }
class D extends C implements I {}
foreach ([['C','A'],['C','B'],['C','N'],['C','X'],['C','Y'],['C','P'],['T','A'],['I','K'],['D','B'],['D','K'],['E','One'],['E','Z']] as [$c, $k]) var_dump((new ReflectionClassConstant($c, $k))->getDocComment());
foreach ((new ReflectionClass('C'))->getReflectionConstants() as $rc) echo $rc->name, '=', var_export($rc->getDocComment(), true), ' ';
echo "\n", new ReflectionClassConstant('C', 'B');
class M {
    /**
     * Multi
     * line
     */
    #[Attr]
    final public const int T = 1;
    /** not mine */

    // comment between
    const U = 2;
    /* plain */ const V = 3;
    /** before method */ function f() {} const W = 4;
    /** d1 */ /** d2 */ const Z = 5;
    public $p; /** trailing */
    const Q = 6;
}
foreach (['T','U','V','W','Z','Q'] as $k) var_dump((new ReflectionClassConstant('M', $k))->getDocComment());
enum F: int { /** a */ case A = 1; case B = 2; /** c */ #[X] case C = 3; }
foreach (F::cases() as $c) var_dump((new ReflectionEnumBackedCase(F::class, $c->name))->getDocComment(), (new ReflectionClassConstant(F::class, $c->name))->getDocComment());
echo new ReflectionClassConstant('M', 'T'); echo new ReflectionClassConstant('E', 'One');"##, r##"string(11) "/** DocT */"
string(11) "/** DocC */"
bool(false)
string(10) "/** two */"
bool(false)
string(11) "/** DocP */"
string(11) "/** DocT */"
string(11) "/** DocI */"
string(11) "/** DocC */"
string(11) "/** DocI */"
string(14) "/** DocCase */"
string(12) "/** DocEK */"
B='/** DocC */' N=false X='/** two */' Y=false P='/** DocP */' A='/** DocT */' 
/** DocC */
Constant [ public int B ] { 2 }
string(36) "/**
     * Multi
     * line
     */"
string(15) "/** not mine */"
bool(false)
bool(false)
string(9) "/** d2 */"
string(15) "/** trailing */"
string(8) "/** a */"
string(8) "/** a */"
bool(false)
bool(false)
string(8) "/** c */"
string(8) "/** c */"
/**
     * Multi
     * line
     */
Constant [ final public int T ] { 1 }
/** DocCase */
Constant [ public E One ] { Object }"##, 0);
}

#[test]
fn object_against_string_ordering() {
    check(r##"$o = new stdClass; class S { function __toString() { return "a"; } } $s = new S; $c = function() {};
foreach ([["o", $o, ""], ["o", $o, "x"], ["o", $o, null], ["o", $o, 1], ["o", $o, 1.5], ["o", $o, true], ["o", $o, false], ["o", $o, []], ["s", $s, "a"], ["s", $s, "b"], ["s", $s, ""], ["c", $c, ""], ["c", $c, "Closure"]] as [$n, $a, $b]) {
  echo $n, ' ', json_encode($b), ': ', json_encode([@($a == $b), @($a != $b), @($a < $b), @($b < $a), @($a > $b), @($b > $a), @($a <= $b), @($a >= $b), @($a <=> $b), @($b <=> $a)]), "\n"; }
enum En { case A; } enum Eb: string { case A = 'a'; }
class D { public $x = 1; } $d = new D; $g = (function() { yield 1; })(); $ao = new ArrayObject([1]); $dt = new DateTime('2020-01-01');
foreach ([["en", En::A, "A"], ["eb", Eb::A, "a"], ["d", $d, "D"], ["d", $d, "1"], ["g", $g, "x"], ["ao", $ao, ""], ["dt", $dt, "2020"], ["o", $o, "0"], ["s", $s, "A"]] as [$n, $a, $b]) {
  echo $n, ' ', json_encode($b), ': ', json_encode([@($a == $b), @($a < $b), @($b < $a), @($a > $b), @($b > $a), @($a <=> $b), @($b <=> $a)]), "\n"; }
$arr = ["b", $o, "a", $d, ""]; sort($arr); echo json_encode(array_map(fn($v) => is_object($v) ? get_class($v) : $v, $arr)), "\n";
$arr = [$o, "b", "a"]; rsort($arr); echo json_encode(array_map(fn($v) => is_object($v) ? get_class($v) : $v, $arr)), "\n";
var_dump(max("z", $o) === $o, min("z", $o), max($o, "z") === $o, in_array("x", [$o]), array_search($o, ["x"]));
$u = ["x", $o, "x"]; usort($u, fn($a, $b) => $a <=> $b); echo json_encode(array_map(fn($v) => is_object($v) ? 'O' : $v, $u)), "\n";
var_dump(match(true) { $o > "a" => 1, default => 2 }, "abc" == $o, $o == "abc", null < $o, $o < null, $o < true, $o < false, [] < $o, 1.5 < $s);"##, r##"o "": [false,true,false,true,true,false,false,true,1,-1]
o "x": [false,true,false,true,true,false,false,true,1,-1]
o null: [false,true,false,true,true,false,false,true,1,-1]
o 1: [true,false,false,false,false,false,true,true,0,0]
o 1.5: [false,true,true,false,false,true,true,false,-1,1]
o true: [true,false,false,false,false,false,true,true,0,0]
o false: [false,true,false,true,true,false,false,true,1,-1]
o []: [false,true,false,true,true,false,false,true,1,-1]
s "a": [true,false,false,false,false,false,true,true,0,0]
s "b": [false,true,true,false,false,true,true,false,-1,1]
s "": [false,true,false,true,true,false,false,true,1,-1]
c "": [false,true,false,true,true,false,false,true,1,-1]
c "Closure": [false,true,false,true,true,false,false,true,1,-1]
en "A": [false,false,false,false,false,1,1]
eb "a": [false,false,false,false,false,1,1]
d "D": [false,false,true,true,false,1,-1]
d "1": [false,false,true,true,false,1,-1]
g "x": [false,false,true,true,false,1,-1]
ao "": [false,false,true,true,false,1,-1]
dt "2020": [false,false,true,true,false,1,-1]
o "0": [false,false,true,true,false,1,-1]
s "A": [false,false,true,true,false,1,-1]
["","a","b","D","stdClass"]
["stdClass","b","a"]
bool(true)
string(1) "z"
bool(true)
bool(false)
bool(false)
["x","x","O"]

Notice: Object of class S could not be converted to float in Command line code on line 12
int(1)
bool(false)
bool(false)
bool(true)
bool(false)
bool(false)
bool(false)
bool(true)
bool(false)"##, 0);
}

#[test]
fn eval_anonymous_classes_are_distinct() {
    check(r##"function anon() { static $i = 0; return eval(sprintf('return new class { private $prop%s; function id() { return %s; } };', ++$i, $i)); }
$a = anon(); $b = anon(); var_dump($a->id(), $b->id(), get_class($a) === get_class($b), $a instanceof $b, $a, $b);
function fresh($body) { return eval("return new class { function v() { return $body; } };"); }
var_dump(fresh('1')->v(), fresh('"two"')->v(), fresh('[3]')->v());
$loop = []; foreach ([1, 2, 3] as $i) { $loop[] = eval("return new class { const K = $i; };"); } echo $loop[0]::K, $loop[1]::K, $loop[2]::K, "\n";
$e1 = eval('return new class extends ArrayObject {};'); $e2 = eval('return new class implements Countable { function count(): int { return 4; } };');
var_dump($e1 instanceof ArrayObject, count($e2), explode("\0", get_class($e1))[0], explode("\0", get_class($e2))[0]);
$mk = function() { return new class {}; }; var_dump(get_class($mk()) === get_class($mk()));
eval('function ef() { return new class { function z() { return "z"; } }; }'); var_dump(ef()->z(), get_class(ef()) === get_class(ef()));"##, r##"int(1)
int(2)
bool(false)
bool(false)
object(class@anonymous)#1 (1) {
  ["prop1":"class@anonymous":private]=>
  NULL
}
object(class@anonymous)#2 (1) {
  ["prop2":"class@anonymous":private]=>
  NULL
}
int(1)
string(3) "two"
array(1) {
  [0]=>
  int(3)
}
123
bool(true)
int(4)
string(21) "ArrayObject@anonymous"
string(19) "Countable@anonymous"
bool(true)
string(1) "z"
bool(true)"##, 0);
}

#[test]
fn parent_type_is_checked() {
    check(r##"class G {} class H extends G { public ?parent $np = null; public parent|int $u = 1; public static ?parent $sp = null;
  function p(parent $x, ?parent $y = null, parent|string $z = "s") { return "ok"; } function r(): parent { return new G; } static function sm(parent ...$v) { return count($v); }
  public function __construct(public ?parent $promo = null) {} }
$h = new H; $g = new G; $h2 = new H;
foreach ([fn() => $h->p($g), fn() => $h->p($h), fn() => $h->p($g, null, 5), fn() => $h->p(1), fn() => $h->p($g, 1), fn() => $h->p($g, $g, []), fn() => $h->p(new stdClass),
  fn() => $h->np = $g, fn() => $h->np = 1, fn() => $h->u = "x", fn() => $h->u = $h2, fn() => H::$sp = $g, fn() => H::$sp = "no", fn() => H::sm($g, $h), fn() => H::sm($g, 3),
  fn() => new H(5), fn() => new H($g), fn() => get_class($h->r())] as $i => $f) {
  try { $r = $f(); echo $i, ': ', is_object($r) ? get_class($r) : var_export($r, true), "\n"; } catch (TypeError $e) { echo $i, ': ', preg_replace('/, called in.*/', '', $e->getMessage()), "\n"; } }
$an = new class extends G { function am(parent $x) { return "am"; } }; echo $an->am($g), "\n"; try { $an->am(3); } catch (TypeError $e) { echo preg_replace('/, called in.*/', '', $e->getMessage()), "\n"; }
$rm = new ReflectionMethod('H', 'p'); echo implode(',', array_map(fn($p) => (string)$p->getType(), $rm->getParameters())), ' ', (new ReflectionProperty('H', 'np'))->getType(), ' ', (new ReflectionProperty('H', 'u'))->getType(), "\n";
$ref = &$h->np; try { $ref = 5; } catch (TypeError $e) { echo $e->getMessage(), "\n"; }
class NoParent { function f($x) { return 1; } } trait TP { public function tp(parent $x) { return "tp"; } } class TU extends G { use TP; } echo (new TU)->tp($g), "\n";"##, r##"0: 'ok'
1: 'ok'
2: 'ok'
3: H::p(): Argument #1 ($x) must be of type G, int given
4: H::p(): Argument #2 ($y) must be of type ?G, int given
5: H::p(): Argument #3 ($z) must be of type G|string, array given
6: H::p(): Argument #1 ($x) must be of type G, stdClass given
7: G
8: Cannot assign int to property H::$np of type ?G
9: Cannot assign string to property H::$u of type G|int
10: H
11: G
12: Cannot assign string to property H::$sp of type ?G
13: 2
14: H::sm(): Argument #2 must be of type G, int given
15: H::__construct(): Argument #1 ($promo) must be of type ?G, int given
16: H
17: 'G'
am
G@anonymous(): Argument #1 ($x) must be of type G, int given
G,?G,G|string ?G G|int
Cannot assign int to reference held by property H::$np of type ?G
tp"##, 0);
}

#[test]
fn deprecated_property_hook() {
    check(r##"class C { public $h { #[Deprecated] get => 1; #[Deprecated("msg", since: "1.0")] set { } } public $k { #[Deprecated] get { return $this->k; } } }
$o = new C; $x = $o->h; $o->h = 2; $y = $o->k; $o->h += 1; var_dump($x);
set_error_handler(function ($n, $s, $f, $l) { echo "H: $s @$l\n"; return true; });
$z = $o->h; foreach ($o as $k => $v) {} var_dump(json_encode($o));
restore_error_handler();
class P { public $a { #[\Deprecated] get => 1; } public $plain { get => 2; set { } } }
class Q extends P { public int $b {
    #[\Deprecated(since: "2.0")]
    set(int $v) { echo "set $v\n"; }
    get => 5;
} public function __construct(#[\SensitiveParameter] public $c = 3 { #[Deprecated("ctor")] get => $this->c; }) {} }
$q = new Q; echo $q->a, $q->plain, $q->b, "\n"; $q->b = 7; $q->plain = 1; echo $q->c, "\n";
var_dump(isset($q->a));
set_error_handler(function ($n, $s, $f, $l) { throw new Exception("thrown: $s @$l"); });
try { echo $q->a; } catch (Exception $e) { echo $e->getMessage(), "\n"; }
try { $q->b = 1; } catch (Exception $e) { echo $e->getMessage(), "\n"; }
interface I { public $i { #[Deprecated] get; } } abstract class Ab { abstract public $j { #[Deprecated] get; } }
class Im extends Ab implements I { public $i { get => 1; } public $j { get => 2; } } $m = new Im; echo $m->i, $m->j, "\n";"##, r##"Deprecated: Method C::$h::get() is deprecated in Command line code on line 2

Deprecated: Method C::$h::set() is deprecated since 1.0, msg in Command line code on line 2

Deprecated: Method C::$k::get() is deprecated in Command line code on line 2

Deprecated: Method C::$h::get() is deprecated in Command line code on line 2

Deprecated: Method C::$h::set() is deprecated since 1.0, msg in Command line code on line 2
int(1)
H: Method C::$h::get() is deprecated @4
H: Method C::$h::get() is deprecated @4
H: Method C::$k::get() is deprecated @4
H: Method C::$h::get() is deprecated @4
H: Method C::$k::get() is deprecated @4
string(16) "{"h":1,"k":null}"

Deprecated: Method P::$a::get() is deprecated in Command line code on line 12
125

Deprecated: Method Q::$b::set() is deprecated since 2.0 in Command line code on line 12
set 7

Deprecated: Method Q::$c::get() is deprecated, ctor in Command line code on line 12
3

Deprecated: Method P::$a::get() is deprecated in Command line code on line 13
bool(true)
thrown: Method P::$a::get() is deprecated @15
thrown: Method Q::$b::set() is deprecated since 2.0 @16
12"##, 0);
}
