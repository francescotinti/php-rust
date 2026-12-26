//! S-195, lot 54: method doc comments in the export, static typed properties in Reflection, Reflection values through hooks, `++`/`--` through hooks and through `__get`/`__set`, `empty()` on a hooked property.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn method_doc_in_export() {
    check(r##"class M { /** doc f */ function f() {} /**
 * multi
 */
 public static function g(int $a) {} function h() {} }
/** fdoc */ function ff() {} echo new ReflectionMethod('M', 'f'), new ReflectionMethod('M', 'g'), new ReflectionMethod('M', 'h'), new ReflectionFunction('ff'); echo new ReflectionClass('M');
"##, r##"/** doc f */
Method [ <user> public method f ] {
  @@ Command line code 1 - 1
}
/**
 * multi
 */
Method [ <user> static public method g ] {
  @@ Command line code 4 - 4

  - Parameters [1] {
    Parameter #0 [ <required> int $a ]
  }
}
Method [ <user> public method h ] {
  @@ Command line code 4 - 4
}
/** fdoc */
Function [ <user> function ff ] {
  @@ Command line code 5 - 5
}
Class [ <user> class M ] {
  @@ Command line code 1-4

  - Constants [0] {
  }

  - Static properties [0] {
  }

  - Static methods [1] {
    /**
 * multi
 */
    Method [ <user> static public method g ] {
      @@ Command line code 4 - 4

      - Parameters [1] {
        Parameter #0 [ <required> int $a ]
      }
    }
  }

  - Properties [0] {
  }

  - Methods [2] {
    /** doc f */
    Method [ <user> public method f ] {
      @@ Command line code 1 - 1
    }

    Method [ <user> public method h ] {
      @@ Command line code 4 - 4
    }
  }
}"##, 0);
}

#[test]
fn static_typed_property_reflection() {
    check(r##"class G {} class H extends G { public static ?G $a = null; public static int $b = 1; public static int $c; public static ?int $d; public static $e; protected static self|int $f = 1; public static array $g = []; }
foreach (['a','b','c','d','e','f','g'] as $p) { $r = new ReflectionProperty('H', $p); $t = $r->getType(); echo $p, '=', $t === null ? 'NULL' : $t, ' ', var_export($r->hasType(), true), ' ', var_export($r->hasDefaultValue(), true), ' ', var_export($r->isInitialized(), true), ' ', $t ? var_export($t->allowsNull(), true) . get_class($t) : '', "\n"; }
echo new ReflectionProperty('H', 'b'), new ReflectionProperty('H', 'c'), new ReflectionProperty('H', 'a');
H::$c = 4; var_dump((new ReflectionProperty('H', 'c'))->isInitialized(), (new ReflectionClass('H'))->getStaticProperties(), (new ReflectionClass('H'))->getDefaultProperties());
try { var_dump((new ReflectionProperty('H', 'd'))->getValue()); } catch (Error $e) { echo $e->getMessage(), "\n"; }
class Par { public static int $inh = 3; protected static ?Par $inst; public static $un; } class Chi extends Par { public static string $own = "o"; }
foreach ([['Chi','inh'],['Chi','inst'],['Chi','own'],['Chi','un'],['Par','inst']] as [$c, $p]) { $r = new ReflectionProperty($c, $p); echo $c, '::', $p, ' ', $r->getType() ?? 'NULL', ' ', var_export($r->isInitialized(), true), ' ', $r->getDeclaringClass()->name, "\n"; }
var_dump((new ReflectionClass('Chi'))->getStaticProperties()); echo new ReflectionClass('Chi');
trait TS { public static int $ts = 1; public static ?array $tu; } class UT { use TS; } $r = new ReflectionProperty('UT', 'ts'); echo $r->getType(), ' ', (new ReflectionProperty('UT', 'tu'))->getType(), ' ', var_export((new ReflectionProperty('UT', 'tu'))->isInitialized(), true), "\n";
(new ReflectionProperty('H', 'd'))->setValue(null, 9); var_dump((new ReflectionProperty('H', 'd'))->isInitialized(), H::$d);
"##, r##"a=?G true true true trueReflectionNamedType
b=int true true true falseReflectionNamedType
c=int true false false falseReflectionNamedType
d=?int true false false trueReflectionNamedType
e=NULL false true true 
f=H|int true true true falseReflectionUnionType
g=array true true true falseReflectionNamedType
Property [ public static int $b = 1 ]
Property [ public static int $c ]
Property [ public static ?G $a = NULL ]
bool(true)
array(6) {
  ["a"]=>
  NULL
  ["b"]=>
  int(1)
  ["c"]=>
  int(4)
  ["e"]=>
  NULL
  ["f"]=>
  int(1)
  ["g"]=>
  array(0) {
  }
}
array(5) {
  ["a"]=>
  NULL
  ["b"]=>
  int(1)
  ["e"]=>
  NULL
  ["f"]=>
  int(1)
  ["g"]=>
  array(0) {
  }
}
Typed static property H::$d must not be accessed before initialization
Chi::inh int true Par
Chi::inst ?Par false Par
Chi::own string true Chi
Chi::un NULL true Par
Par::inst ?Par false Par
array(3) {
  ["own"]=>
  string(1) "o"
  ["inh"]=>
  int(3)
  ["un"]=>
  NULL
}
Class [ <user> class Chi extends Par ] {
  @@ Command line code 6-6

  - Constants [0] {
  }

  - Static properties [4] {
    Property [ public static string $own = 'o' ]
    Property [ public static int $inh = 3 ]
    Property [ protected static ?Par $inst ]
    Property [ public static $un = NULL ]
  }

  - Static methods [0] {
  }

  - Properties [0] {
  }

  - Methods [0] {
  }
}
int ?array false
bool(true)
int(9)"##, 0);
}

#[test]
fn reflection_value_through_hooks() {
    check(r##"class Q { public int $b = 2 { set(int $v) { echo "set $v\n"; $this->b = $v * 2; } get { echo "get\n"; return $this->b + 1; } } public $virt { get => 7; set { echo "vset $value\n"; } } public $ro { get => 1; } }
$q = new Q; $r = new ReflectionProperty('Q', 'b'); $r->setValue($q, 9); var_dump($r->getValue($q), $r->getRawValue($q)); $r->setRawValue($q, 50); var_dump($r->getRawValue($q), $q->b);
$v = new ReflectionProperty('Q', 'virt'); $v->setValue($q, 1); var_dump($v->getValue($q), $v->isVirtual(), $r->isVirtual(), $r->hasHooks(), $v->hasHook(PropertyHookType::Set));
try { $v->getRawValue($q); } catch (Error $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { (new ReflectionProperty('Q', 'ro'))->setValue($q, 1); } catch (Error $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
var_dump(get_object_vars($q), json_encode($q)); foreach ($q as $k => $val) echo "$k=$val ";
var_dump($r->isInitialized($q), $v->isInitialized($q)); var_dump((new ReflectionClass('Q'))->getProperty('b')->getValue($q));"##, r##"set 9
get
int(19)
int(18)
get
int(50)
int(51)
vset 1
int(7)
bool(true)
bool(false)
bool(true)
bool(true)
Error: Must not read from virtual property Q::$virt
Error: Property Q::$ro is read-only
get
get
array(3) {
  ["b"]=>
  int(51)
  ["virt"]=>
  int(7)
  ["ro"]=>
  int(1)
}
string(24) "{"b":51,"virt":7,"ro":1}"
get
b=51 virt=7 ro=1 bool(true)
bool(true)
get
int(51)"##, 0);
}

#[test]
fn incdec_through_hooks() {
    check(r##"class Q { public int $b { set(int $v) { echo "set $v\n"; $this->b = $v; } get { echo "get\n"; return $this->b; } } public $v { get => 5; set { echo "s2 $value\n"; } }
  public $g = 1 { get => $this->g * 2; } public $s = 1 { set => $value + 100; } public array $arr = [] { get => $this->arr; } function inside() { $this->b++; return $this->b; } }
$q = new Q; $q->b = 1; var_dump($q->b++, ++$q->b, $q->b--, --$q->b); $q->v++; ++$q->v; $q->v--; var_dump($q->v++);
var_dump($q->g++, $q->g); var_dump(++$q->s, $q->s); var_dump($q->inside());
try { $q->arr[] = 1; } catch (Error $e) { echo $e->getMessage(), "\n"; }"##, r##"set 1
get
set 2
get
set 3
get
set 2
get
set 1
int(1)
int(3)
int(3)
int(1)
s2 6
s2 6
s2 4
s2 6
int(5)
int(2)
int(6)
int(2)
int(102)
get
set 2
get
int(2)
Indirect modification of Q::$arr is not allowed"##, 0);
}

#[test]
fn incdec_through_magic_get_set() {
    check(r##"class M { function __get($n) { echo "g "; return 1; } function __set($n, $v) { echo "s$v "; } }
$m = new M; $m->x++; ++$m->x; $m->x += 2; $m->x--; var_dump($m->x++);
class M2 { private $d = []; function __get($n) { echo "g "; return $this->d[$n] ?? 0; } function __set($n, $v) { echo "s$v "; $this->d[$n] = $v; } function __isset($n) { echo "i "; return isset($this->d[$n]); } }
$m = new M2; $m->x++; ++$m->x; var_dump($m->x++, $m->x);

class Mb { function __get($n) { echo "g "; return 1; } function __set($n, $v) { echo "s$v "; } }
function f() { $m = new Mb; $m->x++; echo "| "; ++$m->x; echo "| "; $m->y--; echo "| "; return $m->x++; } var_dump(f());
class N { public $decl = 1; function __get($n) { echo "g "; return 1; } function __set($n, $v) { echo "s$v "; } } $n = new N; $n->q++; unset($n->decl); $n->decl++; echo "\n";

class Pv { private $secret = 5; protected $prot = 1; public $pub = 1; function __get($n) { echo "get($n) "; return 10; } function __set($n, $v) { echo "set($n,$v) "; } function in() { $this->secret++; return $this->secret; } }
$p = new Pv; $p->secret++; $p->prot--; $p->pub++; var_dump($p->pub, $p->in());
class Go { function __get($n) { echo "get($n) "; return 3; } } $g = new Go; $g->k++; var_dump($g->k); $g->k++; var_dump($g->k);
class So { function __set($n, $v) { echo "set($n," . var_export($v, true) . ") "; } } $s = new So; @$s->k++; echo "\n";
class Rec { function __get($n) { echo "get "; return $this->$n ?? 0; } function __set($n, $v) { echo "set "; $this->$n = $v; $this->$n++; } } $r = new Rec; $r->z++; var_dump($r->z);
class Ar { private $d = ['a' => [1]]; function &__get($n) { echo "refget "; return $this->d[$n]; } function __set($n, $v) { echo "set "; $this->d[$n] = $v; } } $a = new Ar; $a->n++; var_dump($a->n); $a->s = "x"; $a->s++; var_dump($a->s);
class Ex { function __get($n) { throw new Exception("no $n"); } } try { (new Ex)->q++; } catch (Exception $e) { echo $e->getMessage(), "\n"; }
$dyn = 'x'; $m3 = new Mb; $m3->$dyn++; echo "\n"; $h = new stdClass; $h->o = new Mb; $h->o->x++; echo "\n";
"##, r##"Fatal error: Cannot use temporary expression in write context in Command line code on line 16
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn empty_on_hooked_property() {
    check(r##"class P { public $a { get { echo "ga\n"; return 1; } } public $z { get { echo "gz\n"; return 0; } } public $n { get => null; } public $bk = 0 { get => $this->bk; } public $bs = 5 { set => $value; } public $s { get => "0"; } public $arr { get => []; } }
$p = new P; var_dump(isset($p->a), empty($p->a), isset($p->z), empty($p->z), isset($p->n), empty($p->n), empty($p->bk), isset($p->bk), empty($p->bs), empty($p->s), empty($p->arr));
class V { public $v { get => $this->w; set { $this->w = $value; } } private $w; function inside() { return empty($this->v); } } $v = new V; var_dump(empty($v->v), isset($v->v), $v->inside()); $v->v = 3; var_dump(empty($v->v), isset($v->v), $v->inside());
class K extends P { public $a { get { echo "ka\n"; return 0; } } } var_dump(empty((new K)->a), !empty($p->a) && empty($p->z));
if (empty($p->a)) { echo "empty\n"; } else { echo "not empty\n"; } echo empty($p->z) ? "e" : "n", "\n";"##, r##"ga
ga
gz
gz
bool(true)
bool(false)
bool(true)
bool(true)
bool(false)
bool(true)
bool(true)
bool(true)
bool(false)
bool(true)
bool(true)
bool(true)
bool(false)
bool(true)
bool(false)
bool(true)
bool(false)
ka
ga
gz
bool(true)
bool(true)
ga
not empty
gz
e"##, 0);
}

#[test]
fn plain_properties_unchanged() {
    check(r##"class Plain { public $a = 1; public int $t = 5; public ?int $n = null; private $priv = 3; public readonly int $ro; function __construct() { $this->ro = 1; } function p() { return $this->priv++; } }
$p = new Plain; var_dump($p->a++, ++$p->a, $p->t--, --$p->t, $p->n++, $p->p(), $p->p(), empty($p->a), empty($p->n), isset($p->n), empty($p->zz), isset($p->t));
try { $p->ro++; } catch (Error $e) { echo $e->getMessage(), "\n"; }
class Mg { private $d = ['x' => 0]; function __get($n) { echo "__get $n\n"; return $this->d[$n] ?? null; } function __set($n, $v) { echo "__set $n\n"; $this->d[$n] = $v; } function __isset($n) { echo "__isset $n\n"; return isset($this->d[$n]); } }
$m = new Mg; var_dump($m->x++, empty($m->x), empty($m->y), isset($m->x));
class In { public int $c = 0 { get { return $this->c; } set { $this->c = $value; } } function bump() { return ++$this->c; }
  public int $self = 0 { get { $this->self++; return $this->self; } } public $lazy { get => $this->lazy ??= 7; } }
$i = new In; var_dump($i->bump(), $i->c++, $i->c, $i->self, $i->self, empty($i->lazy), $i->lazy);
class Base { public $h = 1 { get { echo "base get\n"; return $this->h; } set { echo "base set\n"; $this->h = $value; } } }
class Kid extends Base { public $h = 1 { get { echo "kid get\n"; return parent::$h::get() + 10; } } }
$k = new Kid; var_dump($k->h++, $k->h, empty($k->h)); $rp = new ReflectionProperty('Base', 'h'); var_dump($rp->getValue($k)); $rp->setValue($k, 5); var_dump($rp->getRawValue($k));
$u = new Plain; unset($u->a); var_dump(empty($u->a), isset($u->a)); $std = new stdClass; var_dump(empty($std->q), @$std->q++, $std->q);
function byv($o) { return empty($o->a) ? 'e' : 'n'; } echo byv($p), byv($m), byv(new Kid), "\n";"##, r##"int(1)
int(3)
int(5)
int(3)
NULL
int(3)
int(4)
bool(false)
bool(false)
bool(true)
bool(true)
bool(true)
Cannot modify readonly property Plain::$ro
__get x
__set x
__isset x
__get x
__isset y
__isset x
int(0)
bool(false)
bool(true)
bool(true)
int(1)
int(1)
int(2)
int(1)
int(2)
bool(false)
int(7)
kid get
base get
base set
kid get
base get
kid get
base get
int(11)
int(22)
bool(false)
kid get
base get
int(22)
base set
int(5)
bool(true)
bool(false)
bool(true)
NULL
int(1)
n__isset a
ee"##, 0);
}
