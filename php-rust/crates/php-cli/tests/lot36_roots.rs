//! S-195, lot 36: what is not a variable sent to a by-reference parameter, enum and readonly properties taken by reference, hooks over a plain inherited property, reference fetch of a property on a non-object, __CLASS__ in a trait
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn ref_call() {
    check(r##"function r(&$x){$x=9;} r(new stdClass); echo "ok\n"; function v(){return 1;} function r2(&$x){$x=9;} r2(v()); class O{ function v(){return 1;} static function s(){return 2;} } $o=new O; r2($o->v()); r2(O::s()); $f="strlen"; r2($f("ab")); class T{ static function r(&$x){$x=9;} function go(){ self::r(v()); echo "in\n"; } } (new T)->go(); T::r(v()); echo "end\n";"##, r##"Notice: Only variables should be passed by reference in Command line code on line 1
ok

Notice: Only variables should be passed by reference in Command line code on line 1

Notice: Only variables should be passed by reference in Command line code on line 1

Notice: Only variables should be passed by reference in Command line code on line 1

Notice: Only variables should be passed by reference in Command line code on line 1

Notice: Only variables should be passed by reference in Command line code on line 1
in

Notice: Only variables should be passed by reference in Command line code on line 1
end"##, 0);
}

#[test]
fn ref_bound() {
    check(r##"function r(&$x){$x=9;} function &g(){global $G; return $G;} $G=1; r(g()); var_dump($G); function ra(&$x){$x[]=9;} class O{ public $a=[]; function &ra(){return $this->a;} } $o=new O; ra($o->ra()); var_dump($o->a); $b=5; r($a = &$b); var_dump($a,$b); function &lit(){ return 5; } r(lit()); echo "ok\n";"##, r##"int(9)
array(1) {
  [0]=>
  int(9)
}
int(9)
int(9)

Notice: Only variable references should be returned by reference in Command line code on line 1
ok"##, 0);
}

#[test]
fn ref_eval() {
    check(r##"function r(&$x){$x=9;} $i=1; try{ r($i++); }catch(Error $e){echo $e->getMessage(),"\n";} try{ r(++$i); }catch(Error $e){echo $e->getMessage(),"\n";} try{ r($i ?: 2); }catch(Error $e){echo $e->getMessage(),"\n";} try{ r((int)$i); }catch(Error $e){echo $e->getMessage(),"\n";} var_dump($i); try{ r(match(true){true=>$i}); }catch(Error $e){echo $e->getMessage(),"\n";} try{ r(1, $i++); }catch(Error $e){echo $e->getMessage(),"\n";} var_dump($i);"##, r##"r(): Argument #1 ($x) could not be passed by reference
r(): Argument #1 ($x) could not be passed by reference
r(): Argument #1 ($x) could not be passed by reference
r(): Argument #1 ($x) could not be passed by reference
int(3)
r(): Argument #1 ($x) could not be passed by reference
r(): Argument #1 ($x) could not be passed by reference
int(3)"##, 0);
}

#[test]
fn enum_ro() {
    check(r##"enum Foo:int{case A=0;} function f(&$x){$x=1;} try{ $e=Foo::A; f($e->value);}catch(Error $x){echo $x->getMessage(),"\n";} var_dump(Foo::A->value);  try{ $e=Foo::A; $r=&$e->value; $r=1;}catch(Error $x){echo $x->getMessage(),"\n";} var_dump(Foo::A->value);  try{ $e=Foo::A; foreach($e as &$v){$v=1;} }catch(Error $x){echo $x->getMessage(),"\n";} var_dump(Foo::A->value); $e=Foo::A; foreach(["name","value"] as $n){ try{ foreach([1] as &$e->$n){} echo "no\n"; }catch(Error $x){echo $x->getMessage(),"\n";} try{ $e->$n[]=1; echo "no\n"; }catch(Error $x){echo $x->getMessage(),"\n";} try{ $q=1; $e->$n=&$q; echo "no\n"; }catch(Error $x){echo $x->getMessage(),"\n";} } try{ $r=&$e->zz; echo "no\n"; }catch(Error $x){echo $x->getMessage(),"\n";} enum Pure{case X;} $p=Pure::X; try{ $r=&$p->value; echo "no\n"; }catch(Error $x){echo $x->getMessage(),"\n";} try{ $p->zz=1; }catch(Error $x){echo $x->getMessage(),"\n";} try{ $p->zz[]=1; }catch(Error $x){echo $x->getMessage(),"\n";}"##, r##"Cannot indirectly modify readonly property Foo::$value
int(0)
Cannot indirectly modify readonly property Foo::$value
int(0)
Cannot acquire reference to readonly property Foo::$name
int(0)
Cannot indirectly modify readonly property Foo::$name
Cannot indirectly modify readonly property Foo::$name
Cannot indirectly modify readonly property Foo::$name
Cannot indirectly modify readonly property Foo::$value
Cannot indirectly modify readonly property Foo::$value
Cannot indirectly modify readonly property Foo::$value
Cannot create dynamic property Foo::$zz
Cannot create dynamic property Pure::$value
Cannot create dynamic property Pure::$zz
Cannot create dynamic property Pure::$zz"##, 0);
}

#[test]
fn ro_bind() {
    check(r##"class Foo{ public readonly int $bar; function __construct(int &$bar){ $this->bar = &$bar; } } try{ $i=42; new Foo($i);}catch(Error $e){echo $e->getMessage(),"\n";} class T2{ public readonly int $p; public readonly array $q; function __construct(){ $this->p=1; } function a(&$r){ $this->q=&$r; } } $t=new T2; $ref=5; try{ $t->p =& $ref; }catch(Error $e){echo $e->getMessage(),"\n";} $z=[]; try{ $t->a($z); echo "no\n"; }catch(Error $e){echo $e->getMessage(),"\n";} var_dump($t); class T3{ public readonly int $p; } class U extends T3{ function f(){ $x=1; try{ $this->p=&$x; echo "no\n"; }catch(Error $e){echo $e->getMessage(),"\n";} } } (new U)->f(); $t=new T3; $x=1; try{ $t->p=&$x; echo "no\n"; }catch(Error $e){echo $e->getMessage(),"\n";} class V{ public readonly array $a; function __construct(){ $y=[]; try { $this->a[0]=&$y; } catch(Error $e){echo $e->getMessage(),"\n";} } } new V; class W{ public readonly int $p; function __construct(){ $this->p=1; } } $w=new W; $nul=null; try{ $w->p =& $nul; }catch(Error $e){echo $e->getMessage(),"\n";}"##, r##"Cannot indirectly modify readonly property Foo::$bar
Cannot indirectly modify readonly property T2::$p
Cannot indirectly modify readonly property T2::$q
object(T2)#1 (1) {
  ["p"]=>
  int(1)
  ["q"]=>
  uninitialized(array)
}
Cannot indirectly modify readonly property T3::$p
Cannot indirectly modify readonly property T3::$p
Cannot indirectly modify readonly property V::$a
Cannot indirectly modify readonly property W::$p"##, 0);
}

#[test]
fn hook_plain() {
    check(r##"class P{ public $prop; } class B extends P{ public $prop { get => parent::$prop::get(); } } var_dump(new B); var_dump((array)new B); $b=new B; var_dump(isset($b->prop), property_exists($b,"prop"));  class Pa{ public $prop=5; } class Ba extends Pa{ public $prop { get => parent::$prop::get(); } } var_dump((new Ba)->prop); class P2{ public $prop=5; } class B2 extends P2{ public $prop=6 { get => parent::$prop::get(); } } var_dump((new B2)->prop); class Pb{ public $prop; } class Bb extends Pb { public $prop { get => 2; } } var_dump(new Bb); $b=new Bb; $b->prop=4; var_dump($b, $b->prop); class Q{ public int $t; private $pv=1; } class R extends Q { public int $t { get => 3; } public $pv { get => 9; } } var_dump(new R, (new R)->t, (new R)->pv); class Pc{ public $prop { get => 1; } } class Bc extends Pc { public $prop { get => parent::$prop::get(); } } var_dump(new Bc);"##, r##"object(B)#1 (1) {
  ["prop"]=>
  NULL
}
array(1) {
  ["prop"]=>
  NULL
}
bool(false)
bool(true)
NULL
int(6)
object(Bb)#2 (1) {
  ["prop"]=>
  NULL
}
object(Bb)#2 (1) {
  ["prop"]=>
  int(4)
}
int(2)
object(R)#1 (1) {
  ["t"]=>
  uninitialized(int)
  ["pv":"Q":private]=>
  int(1)
}
int(3)
int(9)
object(Bc)#1 (0) {
}"##, 0);
}

#[test]
fn modify_scalar() {
    check(r##"foreach([1,1.5,"s",true,false,[1]] as $n){ try{ $r=&$n->a; echo "no\n"; }catch(Error $x){echo $x->getMessage(),"\n";} try{ $p="q"; $r=&$n->$p; echo "no\n"; }catch(Error $x){echo $x->getMessage(),"\n";} try{ $r=&$n->a->b[1]; echo "no\n"; }catch(Error $x){echo $x->getMessage(),"\n";} } try{ $r=&$undef->a; echo "no\n"; }catch(Error $x){echo $x->getMessage(),"\n";} try{ $arr=[]; $r=&$arr["k"]->a; echo "no\n"; }catch(Error $x){echo $x->getMessage(),"\n";} var_dump($arr); $n=null; $u=null; try{ $r=&$n->a; var_dump($n); }catch(Error $x){echo $x->getMessage(),"\n";} $u=[1]; try{ $r=&$u[0]->a; }catch(Error $x){echo $x->getMessage(),"\n";} try{ foreach([1] as $k=>&$v){} $s=3; foreach($s->a as &$v){} echo "no\n"; }catch(Error $x){echo $x->getMessage(),"\n";} $s="hello"; $a=true; try { $a->p =& $s; } catch (Error $e) { echo $e->getMessage(), "\n"; } try { $a->p = $s; } catch (Error $e) { echo $e->getMessage(), "\n"; } $c=function(){}; try { $r=&$c->zz; } catch (Error $e) { echo $e->getMessage(), "\n"; } function gg(){ yield 1; } $g=gg(); try { $r=&$g->zz; } catch (Error $e) { echo $e->getMessage(), "\n"; }"##, r##"Attempt to modify property "a" on int
Attempt to modify property "q" on int
Attempt to modify property "a" on int
Attempt to modify property "a" on float
Attempt to modify property "q" on float
Attempt to modify property "a" on float
Attempt to modify property "a" on string
Attempt to modify property "q" on string
Attempt to modify property "a" on string
Attempt to modify property "a" on true
Attempt to modify property "q" on true
Attempt to modify property "a" on true
Attempt to modify property "a" on false
Attempt to modify property "q" on false
Attempt to modify property "a" on false
Attempt to modify property "a" on array
Attempt to modify property "q" on array
Attempt to modify property "a" on array
Attempt to modify property "a" on null
Attempt to modify property "a" on null
array(1) {
  ["k"]=>
  NULL
}
Attempt to modify property "a" on null
Attempt to modify property "a" on int
Attempt to modify property "a" on int
Attempt to modify property "p" on true
Attempt to assign property "p" on true
Cannot create dynamic property Closure::$zz
Cannot create dynamic property Generator::$zz"##, 0);
}

#[test]
fn trait_class() {
    check(r##"trait T { function g(){ $x = __CLASS__; return $x; } function h(){ echo __CLASS__, "\n"; return strlen(__CLASS__); } function k($d = __CLASS__){ return $d; } const K = __CLASS__; public $p = __CLASS__; static function s(){ return fn() => __CLASS__; } static $sp = __CLASS__; function m(){ return [__CLASS__, __METHOD__, __TRAIT__, function(){ return __CLASS__; }]; } } class A { use T; } class B extends A {} $a=new A; var_dump($a->g(), $a->h(), $a->k(), A::K, $a->p, (A::s())(), A::$sp); [$c,$m,$t,$f]=(new B)->m(); var_dump($c,$m,$t,$f()); trait U { use T; function u(){ return __CLASS__; } } class D { use U; } var_dump((new D)->u(), (new D)->g()); class Plain { function f(){ return __CLASS__; } } var_dump((new Plain)->f(), __CLASS__);"##, r##"A
string(1) "A"
int(1)
string(1) "A"
string(1) "A"
string(1) "A"
string(1) "A"
string(1) "A"
string(1) "A"
string(4) "T::m"
string(1) "T"
string(1) "A"
string(1) "D"
string(1) "D"
string(5) "Plain"
string(0) """##, 0);
}
