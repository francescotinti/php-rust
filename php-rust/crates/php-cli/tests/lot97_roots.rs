//! S-195, lot 97: private hooked properties, `&__get` written through, class constants evaluated at the first `new`, lone
//! references in copied arrays, offsets of every container, generator hooks, hooks in `var_export`, traits met twice.
//! Expected output and exit code = PHP 8.5.7.
//! Generato con assistenza AI (Claude Opus 5.6).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn bind_to_a_call_c() {
    check(
        r###"class P{function __call($n,$a){var_dump($a);}static function __callStatic($n,$a){var_dump($a);}} $x=1;$p=new P;call_user_func_array([$p,'b'],[&$x]);call_user_func([$p,'b'],$x);call_user_func_array('P::z',[&$x]);$p->b(...[&$x]);$f=[$p,'u'];$f(...[&$x]);call_user_func_array([$p,'b'],[$x]);"###,
        r###"array(1) {
  [0]=>
  &int(1)
}
array(1) {
  [0]=>
  int(1)
}
array(1) {
  [0]=>
  &int(1)
}
array(1) {
  [0]=>
  int(1)
}
array(1) {
  [0]=>
  int(1)
}
array(1) {
  [0]=>
  int(1)
}"###,
        0,
    );
}

#[test]
fn bind_to_a_call_dyn_f() {
    check(
        r###"class T{public int $i=2;public ?A $a=null;public $u;} function h(){return "zz";}$t=new T;$n=null;try{$t->d=&h();}catch(Error $x){echo get_class($x),$x->getMessage();}"###,
        r###"Deprecated: Creation of dynamic property T::$d is deprecated in Command line code on line 1

Notice: Only variables should be assigned by reference in Command line code on line 1"###,
        0,
    );
}

#[test]
fn bind_to_a_call_dyn_m() {
    check(
        r###"class T{public int $i=2;public ?A $a=null;public $u;} class M{function h(){return "zz";}} $m=new M;$t=new T;$n=null;try{$t->d=&$m->h();}catch(Error $x){echo get_class($x),$x->getMessage();}"###,
        r###"Deprecated: Creation of dynamic property T::$d is deprecated in Command line code on line 1

Notice: Only variables should be assigned by reference in Command line code on line 1"###,
        0,
    );
}

#[test]
fn bind_to_a_call_lz_f() {
    check(
        r###"class T{public int $i=2;public ?A $a=null;public $u;} function h(){return "zz";}$t=new T;$n=null;try{$l=(new ReflectionClass("T"))->newLazyGhost(function($o){echo "init";});$l->u=&h();var_dump($l->u);}catch(Error $x){echo get_class($x),$x->getMessage();}"###,
        r###"init
Notice: Only variables should be assigned by reference in Command line code on line 1
string(2) "zz""###,
        0,
    );
}

#[test]
fn bind_to_a_call_lz_m() {
    check(
        r###"class T{public int $i=2;public ?A $a=null;public $u;} class M{function h(){return "zz";}} $m=new M;$t=new T;$n=null;try{$l=(new ReflectionClass("T"))->newLazyGhost(function($o){echo "init";});$l->u=&$m->h();var_dump($l->u);}catch(Error $x){echo get_class($x),$x->getMessage();}"###,
        r###"init
Notice: Only variables should be assigned by reference in Command line code on line 1
string(2) "zz""###,
        0,
    );
}

#[test]
fn bind_to_a_call_nul_f() {
    check(
        r###"class T{public int $i=2;public ?A $a=null;public $u;} function h(){return "zz";}$t=new T;$n=null;try{$n->x=&h();}catch(Error $x){echo get_class($x),$x->getMessage();}"###,
        r###"ErrorAttempt to modify property "x" on null"###,
        0,
    );
}

#[test]
fn bind_to_a_call_nul_m() {
    check(
        r###"class T{public int $i=2;public ?A $a=null;public $u;} class M{function h(){return "zz";}} $m=new M;$t=new T;$n=null;try{$n->x=&$m->h();}catch(Error $x){echo get_class($x),$x->getMessage();}"###,
        r###"ErrorAttempt to modify property "x" on null"###,
        0,
    );
}

#[test]
fn bind_to_a_call_th() {
    check(
        r###"class K{function f(){$args=[&$this,'k'=>&$this];$a=array_slice($args,0,1);var_dump($args);var_dump($a);[$q]=[&$this];}} (new K)->f();"###,
        r###"array(2) {
  [0]=>
  object(K)#1 (0) {
  }
  ["k"]=>
  object(K)#1 (0) {
  }
}
array(1) {
  [0]=>
  object(K)#1 (0) {
  }
}"###,
        0,
    );
}

#[test]
fn bind_to_a_call_ty2_f() {
    check(
        r###"class T{public int $i=2;public ?A $a=null;public $u;} function h(){return "zz";}$t=new T;$n=null;try{$t->a=&h();}catch(Error $x){echo get_class($x),$x->getMessage();}"###,
        r###"Notice: Only variables should be assigned by reference in Command line code on line 1"###,
        0,
    );
}

#[test]
fn bind_to_a_call_ty_f() {
    check(
        r###"class T{public int $i=2;public ?A $a=null;public $u;} function h(){return "zz";}$t=new T;$n=null;try{$t->i=&h();}catch(Error $x){echo get_class($x),$x->getMessage();}"###,
        r###"Notice: Only variables should be assigned by reference in Command line code on line 1"###,
        0,
    );
}

#[test]
fn class_constants_at_new_a() {
    check(
        r###"class A{const X=self::Y;const Y=NOPE;} for($i=0;$i<2;$i++)try{new A;}catch(Error $e){echo $e->getMessage(),$e->getLine(),"
";} echo 'z';"###,
        r###"Undefined constant "NOPE"1
Undefined constant "NOPE"1
z"###,
        0,
    );
}

#[test]
fn class_constants_at_new_b() {
    check(
        r###"class P{const X=NOPE;} class C extends P{const X=1;} try{new C;}catch(Error $e){echo $e->getMessage();} interface I{const Q=ZIP;} class D implements I{} try{new D;}catch(Error $e){echo $e->getMessage();}"###,
        r###"Undefined constant "ZIP""###,
        0,
    );
}

#[test]
fn class_constants_at_new_c() {
    check(
        r###"spl_autoload_register(function($n){echo "[$n]";}); class A{const X=B::Z;public static $s=C::Z;public $p=D::Z;} for($i=0;$i<2;$i++)try{new A;}catch(Error $e){echo $e->getMessage(),"
";}"###,
        r###"[B]Class "B" not found
[B]Class "B" not found"###,
        0,
    );
}

#[test]
fn class_constants_at_new_d() {
    check(
        r###"spl_autoload_register(function($n){echo "[$n]";eval("class $n{const Z='$n';}");}); class A{const X=B::Z;public static $s=C::Z;public $p=D::Z;const Y=E::Z;} var_dump(new A);echo A::$s,A::X;var_dump(new A);"###,
        r###"[B][E][D][C]object(A)#2 (1) {
  ["p"]=>
  string(1) "D"
}
CBobject(A)#2 (1) {
  ["p"]=>
  string(1) "D"
}"###,
        0,
    );
}

#[test]
fn class_constants_at_new_e() {
    check(
        r###"enum E{case V;case W;} class A{public $p=E::V;const C=E::W;} $a=new A;var_dump($a,A::C,new A);$z=new stdClass;var_dump($z);"###,
        r###"object(A)#3 (1) {
  ["p"]=>
  enum(E::V)
}
enum(E::W)
object(A)#4 (1) {
  ["p"]=>
  enum(E::V)
}
object(stdClass)#4 (0) {
}"###,
        0,
    );
}

#[test]
fn class_constants_at_new_f() {
    check(
        r###"class A{public static int $s=self::K;const K='zz';} try{echo A::$s;}catch(Error $e){echo get_class($e),$e->getMessage();} try{new A;}catch(Error $e){echo get_class($e),$e->getMessage();}"###,
        r###"TypeErrorCannot assign string to property A::$s of type intTypeErrorCannot assign string to property A::$s of type int"###,
        0,
    );
}

#[test]
fn class_constants_at_new_g() {
    check(
        r###"class A{const BAD=NOPE;public static $s=1;public static $t=[PHP_INT_SIZE];} try{echo A::$s;}catch(Error $e){echo $e->getMessage();}try{echo A::$t[0];}catch(Error $e){echo $e->getMessage();}try{A::$s=2;}catch(Error $e){echo $e->getMessage();}"###,
        r###"Undefined constant "NOPE"Undefined constant "NOPE"Undefined constant "NOPE""###,
        0,
    );
}

#[test]
fn class_constants_at_new_j() {
    check(
        r###"class A{const X=NOPE;} class B{function m(){return new A;}} (new B)->m();"###,
        r###"Fatal error: Uncaught Error: Undefined constant "NOPE" in Command line code:1
Stack trace:
#0 Command line code(1): B->m()
#1 {main}
  thrown in Command line code on line 1"###,
        255,
    );
}

#[test]
fn class_constants_at_new_l() {
    check(
        r###"class A{const X=NOPE;} try{(new ReflectionClass('A'))->newInstanceWithoutConstructor();}catch(Error $e){echo $e->getMessage();}try{(new ReflectionClass('A'))->newInstance();}catch(Error $e){echo $e->getMessage();}"###,
        r###"Undefined constant "NOPE"Undefined constant "NOPE""###,
        0,
    );
}

#[test]
fn class_constants_at_new_m() {
    check(
        r###"trait T{public static $q=NOPE;} class A{use T;} try{new A;}catch(Error $e){echo $e->getMessage();}"###,
        r###"Undefined constant "NOPE""###,
        0,
    );
}

#[test]
fn class_constants_at_new_newc1() {
    check(
        r###"class C{const X=NOPE;} try{new C; echo 'made';}catch(Error $e){echo $e->getMessage(),$e->getLine();}"###,
        r###"Undefined constant "NOPE"1"###,
        0,
    );
}

#[test]
fn class_constants_at_new_newc2() {
    check(
        r###"class C{static $s=NOPE;} try{new C; echo 'made';}catch(Error $e){echo $e->getMessage();}"###,
        r###"Undefined constant "NOPE""###,
        0,
    );
}

#[test]
fn class_constants_at_new_newc3() {
    check(
        r###"interface I{const X=NOPE;} class C implements I{} try{new C; echo 'made';}catch(Error $e){echo $e->getMessage();}"###,
        r###"Undefined constant "NOPE""###,
        0,
    );
}

#[test]
fn class_constants_at_new_newc4() {
    check(
        r###"class P{const X=NOPE;} class C extends P{} try{new C; echo 'made';}catch(Error $e){echo $e->getMessage();}"###,
        r###"Undefined constant "NOPE""###,
        0,
    );
}

#[test]
fn class_constants_at_new_newc5() {
    check(
        r###"class C{static $s=NOPE; static $t=1;} try{echo C::$t;}catch(Error $e){echo $e->getMessage();}"###,
        r###"Undefined constant "NOPE""###,
        0,
    );
}

#[test]
fn class_constants_at_new_newc6() {
    check(
        r###"spl_autoload_register(function($c){echo "L$c ";}); class C{const X=Q::Z;} try{new C;}catch(Error $e){echo $e->getMessage();} try{new C;echo 'again';}catch(Error $e){echo $e->getMessage();}"###,
        r###"LQ Class "Q" not foundLQ Class "Q" not found"###,
        0,
    );
}

#[test]
fn class_constants_at_new_o() {
    check(
        r###"class E1 extends Exception{const C=NOPE;} try{throw new E1('x');}catch(Error $e){echo $e->getMessage(),$e->getLine();}"###,
        r###"Undefined constant "NOPE"1"###,
        0,
    );
}

#[test]
fn class_constants_at_new_p() {
    check(
        r###"class A{const X=1/0;} try{new A;}catch(Error $e){echo $e->getMessage();} class A2{public $p=[1]['k'];} try{new A2;}catch(Error $e){echo $e->getMessage();} $a=new A2;var_dump($a);"###,
        r###"Division by zero
Warning: Undefined array key "k" in Command line code on line 1
object(A2)#2 (1) {
  ["p"]=>
  NULL
}"###,
        0,
    );
}

#[test]
fn class_constants_trace() {
    check(
        r###"class A { function m(){ eval('throw new Exception("x");'); } const D=self::E; const E=NOPE97; static $s=1; } try { new A; } catch (Error $e) { echo $e->getMessage(), "
", $e->getTraceAsString(), "
"; }"###,
        r###"Undefined constant "NOPE97"
#0 {main}"###,
        0,
    );
}

#[test]
fn int_past_array_access_b() {
    check(
        r###"declare(strict_types=1);class A{public self|float|null $af=null;public float|string $fs="5";public float $f=1.0;} class H implements ArrayAccess{public $d=[];function offsetExists($k):bool{return true;}function offsetGet($k):mixed{return $this->d[$k];}function offsetSet($k,$v):void{$this->d[$k]=$v;}function offsetUnset($k):void{}} $h=new H;$h[0]=[new A];$h[0][0]->af=6;var_dump($h[0][0]->af);"###,
        r###"Notice: Indirect modification of overloaded element of H has no effect in Command line code on line 1
float(6)"###,
        0,
    );
}

#[test]
fn int_past_array_access_c() {
    check(
        r###"declare(strict_types=1);class A{public self|float|null $af=null;public float|string $fs="5";public float $f=1.0;} class H implements ArrayAccess{public $d=[];function offsetExists($k):bool{return true;}function offsetGet($k):mixed{return $this->d[$k];}function offsetSet($k,$v):void{$this->d[$k]=$v;}function offsetUnset($k):void{}} $h=new H;$h[0]=new A;$h[0]->af=6;var_dump($h[0]->af);"###,
        r###"float(6)"###,
        0,
    );
}

#[test]
fn int_past_array_access_d() {
    check(
        r###"declare(strict_types=1);class A{public self|float|null $af=null;public float|string $fs="5";public float $f=1.0;} class H implements ArrayAccess{public $d=[];function offsetExists($k):bool{return true;}function offsetGet($k):mixed{return $this->d[$k];}function offsetSet($k,$v):void{$this->d[$k]=$v;}function offsetUnset($k):void{}} $h=new H;$h[0]=[new A];$h[0][0]->f=6;$h[0][0]->fs=6;var_dump($h[0][0]);"###,
        r###"Notice: Indirect modification of overloaded element of H has no effect in Command line code on line 1

Notice: Indirect modification of overloaded element of H has no effect in Command line code on line 1
object(A)#2 (3) {
  ["af"]=>
  NULL
  ["fs"]=>
  float(6)
  ["f"]=>
  float(6)
}"###,
        0,
    );
}

#[test]
fn magic_get_written_through_a1() {
    check(
        r###"class B{function __get($n){return 1;}} $a=new B; try{$a->x[]=2;}catch(Error $e){echo $e->getMessage();} try{$a->x[0]++;}catch(Error $e){echo $e->getMessage();} try{unset($a->x[0]);}catch(Error $e){echo $e->getMessage();} try{$a->x->y=1;}catch(Error $e){echo $e->getMessage();} try{$r=&$a->x[0];}catch(Error $e){echo $e->getMessage();}"###,
        r###"Notice: Indirect modification of overloaded property B::$x has no effect in Command line code on line 1
Cannot use a scalar value as an array
Notice: Indirect modification of overloaded property B::$x has no effect in Command line code on line 1
Cannot use a scalar value as an array
Notice: Indirect modification of overloaded property B::$x has no effect in Command line code on line 1
Cannot unset offset in a non-array variable
Notice: Indirect modification of overloaded property B::$x has no effect in Command line code on line 1
Attempt to assign property "y" on int
Notice: Indirect modification of overloaded property B::$x has no effect in Command line code on line 1
Cannot use a scalar value as an array"###,
        0,
    );
}

#[test]
fn magic_get_written_through_a2() {
    check(
        r###"class B{function __get($n){return null;}} $a=new B; $a->x[]=2; $a->x['p']['q']=1; $r=&$a->x['z']; unset($a->x[0]); unset($a->x->k); foreach($a->x as &$v); echo 'k';"###,
        r###"Notice: Indirect modification of overloaded property B::$x has no effect in Command line code on line 1

Notice: Indirect modification of overloaded property B::$x has no effect in Command line code on line 1

Notice: Indirect modification of overloaded property B::$x has no effect in Command line code on line 1

Notice: Indirect modification of overloaded property B::$x has no effect in Command line code on line 1

Notice: Indirect modification of overloaded property B::$x has no effect in Command line code on line 1

Notice: Indirect modification of overloaded property B::$x has no effect in Command line code on line 1

Warning: foreach() argument must be of type array|object, null given in Command line code on line 1
k"###,
        0,
    );
}

#[test]
fn magic_get_written_through_a3() {
    check(
        r###"class B{public $i;function __construct(){$this->i=new C;}} class C{private $d=['m'=>[1]];function &__get($n){return $this->d[$n];}} $b=new B;$b->i->m[]=2;$r=&$b->i->m[0];$r=7;$n='m';$b->i->$n[]=3;$q=&$b->i->$n;$q[]=4;unset($b->i->m[1]);sort($b->i->m);echo json_encode($b->i->m);"###,
        r###"[3,4,7]"###,
        0,
    );
}

#[test]
fn magic_get_written_through_a4() {
    check(
        r###"class T{} $t=new T;unset($t->b->c);unset($t->d['x']);unset($t->e);var_dump($t);class F{private $p=[1];} $f=new F;try{unset($f->p[0]);}catch(Error $e){echo $e->getMessage();} var_dump($f);"###,
        r###"Deprecated: Creation of dynamic property T::$b is deprecated in Command line code on line 1

Deprecated: Creation of dynamic property T::$d is deprecated in Command line code on line 1
object(T)#1 (2) {
  ["b"]=>
  NULL
  ["d"]=>
  NULL
}
Cannot access private property F::$pobject(F)#2 (1) {
  ["p":"F":private]=>
  array(1) {
    [0]=>
    int(1)
  }
}"###,
        0,
    );
}

#[test]
fn magic_get_written_through_a5() {
    check(
        r###"class T{private $a=[1,2];function __unset($n){echo 'U';}function __get($n){echo 'G';return $this->$n;}} $t=new T;unset($t->a[0]);unset($t->a);unset($t->zz['k']);var_dump($t);"###,
        r###"G
Notice: Indirect modification of overloaded property T::$a has no effect in Command line code on line 1
UG
Warning: Undefined property: T::$zz in Command line code on line 1

Notice: Indirect modification of overloaded property T::$zz has no effect in Command line code on line 1
object(T)#1 (1) {
  ["a":"T":private]=>
  array(2) {
    [0]=>
    int(1)
    [1]=>
    int(2)
  }
}"###,
        0,
    );
}

#[test]
fn magic_get_written_through_a6() {
    check(
        r###"class H{private $s=[1,2];public $p{&get=>$this->s;} public $o{get=>new ArrayObject([1,2]);} public $v{get=>[1,2];}} $h=new H;unset($h->p[0]);echo json_encode($h->p);unset($h->o[0]);try{unset($h->v[0]);}catch(Error $e){echo $e->getMessage();} try{unset($h->v['a']['b']);}catch(Error $e){echo $e->getMessage();}"###,
        r###"{"1":2}Indirect modification of H::$v is not allowedIndirect modification of H::$v is not allowed"###,
        0,
    );
}

#[test]
fn magic_get_written_through_a7() {
    check(
        r###"class A{private int $n=1;function &__get($k){return $this->$k;}} $a=new A;$r=&$a->n;try{$r='zz';}catch(Error $e){echo $e->getMessage();}$r='5';var_dump($a->n);"###,
        r###"Cannot assign string to reference held by property A::$n of type intint(5)"###,
        0,
    );
}

#[test]
fn magic_get_written_through_a8() {
    check(
        r###"class A{public $x=['k'=>1];function __construct(){unset($this->x);} function &__get($n){echo 'G';$this->x=['k'=>2];return $this->x;}} $a=new A;$a->x['j']=3;$a->x['l']=4;var_dump($a->x);"###,
        r###"Garray(3) {
  ["k"]=>
  int(2)
  ["j"]=>
  int(3)
  ["l"]=>
  int(4)
}"###,
        0,
    );
}

#[test]
fn magic_get_written_through_a9() {
    check(
        r###"class A{function &__get($n){echo "G$n ";$z=[1];return $z;}} $a=new A;$a->x[]=2;$a->x['a']['b']=3;foreach($a->y as $k=>&$v)$v++;echo count($a->x);"###,
        r###"Gx Gx Gy Gx 1"###,
        0,
    );
}

#[test]
fn magic_get_written_through_app() {
    check(
        r###"class A{public $d=['x'=>[1],'n'=>1]; function &__get($n){echo "G";return $this->d[$n];} function __set($n,$v){echo "S";$this->d[$n]=$v;}} $a=new A; $a->x[]=2; echo json_encode($a->d);"###,
        r###"G{"x":[1,2],"n":1}"###,
        0,
    );
}

#[test]
fn magic_get_written_through_arg() {
    check(
        r###"class A{public $d=['x'=>[1],'n'=>1]; function &__get($n){echo "G";return $this->d[$n];} function __set($n,$v){echo "S";$this->d[$n]=$v;}} $a=new A; function f(&$q){$q=9;} f($a->n); echo json_encode($a->d);"###,
        r###"G{"x":[1],"n":9}"###,
        0,
    );
}

#[test]
fn magic_get_written_through_assignref() {
    check(
        r###"class B{function __get($n){return 1;} function __set($n,$v){}} $a=new B; $b=1; try{$a->x=&$b;}catch(Error $e){echo $e->getMessage();}"###,
        r###"Notice: Indirect modification of overloaded property B::$x has no effect in Command line code on line 1
Cannot assign by reference to overloaded object"###,
        0,
    );
}

#[test]
fn magic_get_written_through_assignref2() {
    check(
        r###"class B{private $x=1; function &__get($n){return $this->x;}} $a=new B; $b=2; try{$a->x=&$b;}catch(Error $e){echo $e->getMessage();}"###,
        r###"Cannot assign by reference to overloaded object"###,
        0,
    );
}

#[test]
fn magic_get_written_through_b2() {
    check(
        r###"class A{function __get($n){throw new Exception('no');}} $a=new A;foreach(['$a->x[]=1;','$r=&$a->x;','unset($a->x[0]);','$b=1;$a->x=&$b;','$a->x[0]++;'] as $c)try{eval($c);}catch(Exception $e){echo $e->getMessage(),$e->getLine();}$a->x=1;echo 'z';"###,
        r###"no1no1no1no1no1
Deprecated: Creation of dynamic property A::$x is deprecated in Command line code on line 1
z"###,
        0,
    );
}

#[test]
fn magic_get_written_through_b3() {
    check(
        r###"class A{private $d=[];function &__get($n){return $this->d[$n];}function __set($n,$v){echo 'S';$this->d[$n]=$v;}} $a=new A;$a->x['a']=1;$a->y->z??=5;"###,
        r###"Fatal error: Uncaught Error: Attempt to assign property "z" on null in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"###,
        255,
    );
}

#[test]
fn magic_get_written_through_b4() {
    check(
        r###"class A{private $d=[];function &__get($n){return $this->d[$n];}function __set($n,$v){echo 'S';$this->d[$n]=$v;}} $a=new A;$a->x['a']??=1;$a->x['a']??=2;$a->q??=3;echo json_encode($a->x),$a->q;"###,
        r###"S{"a":1}3"###,
        0,
    );
}

#[test]
fn magic_get_written_through_b6() {
    check(
        r###"class A{private $d=['l'=>[3,[4]]];function &__get($n){return $this->d[$n];}} $a=new A;[$a->l[0],[$a->k]]=[1,[2]];[$x,[&$y]]=$a->l;$y=8;list('a'=>$a->l['z'])=['a'=>6];echo json_encode($a->l),$a->k;"###,
        r###"Deprecated: Creation of dynamic property A::$k is deprecated in Command line code on line 1
{"0":1,"1":[8],"z":6}2"###,
        0,
    );
}

#[test]
fn magic_get_written_through_b7() {
    check(
        r###"class A{private $d=['l'=>[3]];function &__get($n){return $this->d[$n];}} $a=new A;$c=clone $a;$c->l[]=4;echo json_encode([$a->l,$c->l]);function &f($o){return $o->l[0];}$r=&f($a);$r=0;echo json_encode($a->l);"###,
        r###"[[3],[3,4]][0]"###,
        0,
    );
}

#[test]
fn magic_get_written_through_b9() {
    check(
        r###"class A{public function &__get($n){return $this->$n;}} $a=new A;$a->x[]=1;var_dump($a);$a->x[]=2;var_dump($a);"###,
        r###"Deprecated: Creation of dynamic property A::$x is deprecated in Command line code on line 1
object(A)#1 (1) {
  ["x"]=>
  array(1) {
    [0]=>
    int(1)
  }
}
object(A)#1 (1) {
  ["x"]=>
  array(2) {
    [0]=>
    int(1)
    [1]=>
    int(2)
  }
}"###,
        0,
    );
}

#[test]
fn magic_get_written_through_bind() {
    check(
        r###"class A{public $d=['x'=>[1],'n'=>1]; function &__get($n){echo "G";return $this->d[$n];} function __set($n,$v){echo "S";$this->d[$n]=$v;}} $a=new A; $r=&$a->x; $r=5; echo json_encode($a->d);"###,
        r###"G{"x":5,"n":1}"###,
        0,
    );
}

#[test]
fn magic_get_written_through_bind2() {
    check(
        r###"class A{public $d=['x'=>[1],'n'=>1]; function &__get($n){echo "G";return $this->d[$n];} function __set($n,$v){echo "S";$this->d[$n]=$v;}} $a=new A; $r=&$a->x[0]; $r=5; echo json_encode($a->d);"###,
        r###"G{"x":[5],"n":1}"###,
        0,
    );
}

#[test]
fn magic_get_written_through_byval() {
    check(
        r###"class B{function __get($n){return [1];}} $a=new B; $a->x[]=2; $r=&$a->x; function f(&$q){} f($a->y); foreach($a->z as &$v); unset($a->x[0]); echo 'k';"###,
        r###"Notice: Indirect modification of overloaded property B::$x has no effect in Command line code on line 1

Notice: Indirect modification of overloaded property B::$x has no effect in Command line code on line 1

Notice: Indirect modification of overloaded property B::$y has no effect in Command line code on line 1

Notice: Indirect modification of overloaded property B::$z has no effect in Command line code on line 1

Notice: Indirect modification of overloaded property B::$x has no effect in Command line code on line 1
k"###,
        0,
    );
}

#[test]
fn magic_get_written_through_c1() {
    check(
        r###"class A{public function __get($n){return $n;}} $a=new A;$b=[1];$a->x=&$b[0];"###,
        r###"Notice: Indirect modification of overloaded property A::$x has no effect in Command line code on line 1

Fatal error: Uncaught Error: Cannot assign by reference to overloaded object in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"###,
        255,
    );
}

#[test]
fn magic_get_written_through_c2() {
    check(
        r###"class A{public $o;function __get($n){return 5;}} $a=new A;$b=2;$a->o=&$b;$b=3;echo $a->o;$k='zz';try{$a->$k=&$b;}catch(Error $e){echo $e->getMessage();}$a->o=new A;try{$a->o->q=&$b;}catch(Error $e){echo $e->getMessage();}"###,
        r###"3
Notice: Indirect modification of overloaded property A::$zz has no effect in Command line code on line 1
Cannot assign by reference to overloaded object
Notice: Indirect modification of overloaded property A::$q has no effect in Command line code on line 1
Cannot assign by reference to overloaded object"###,
        0,
    );
}

#[test]
fn magic_get_written_through_c3() {
    check(
        r###"class A{function __get($n){return 5;}} function &g(){static $s=1;return $s;} function h(){return 1;} $a=new A;try{$a->o=&g();}catch(Error $e){echo $e->getMessage();}try{$a->o=&h();}catch(Error $e){echo $e->getMessage();}"###,
        r###"Notice: Indirect modification of overloaded property A::$o has no effect in Command line code on line 1
Cannot assign by reference to overloaded object
Notice: Indirect modification of overloaded property A::$o has no effect in Command line code on line 1
Cannot assign by reference to overloaded object"###,
        0,
    );
}

#[test]
fn magic_get_written_through_c4() {
    check(
        r###"set_error_handler(function($n,$m){throw new ErrorException($m);});class A{function __get($n){return [];}} $a=new A;try{$a->x[]=1;}catch(Exception $e){echo $e->getMessage();}try{$r=&$a->x;}catch(Exception $e){echo $e->getMessage();}var_dump(isset($r));"###,
        r###"Indirect modification of overloaded property A::$x has no effectIndirect modification of overloaded property A::$x has no effectbool(false)"###,
        0,
    );
}

#[test]
fn magic_get_written_through_closurebind() {
    check(
        r###"class B{private $d=['x'=>1]; function &__get($n){$r=&$this->d[$n]; return $r;}} $a=new B; $f=function() use(&$a){$a->x=5;}; $s=&$a->x; $s=3; echo $a->x;"###,
        r###"3"###,
        0,
    );
}

#[test]
fn magic_get_written_through_d1() {
    check(
        r###"class A{private $d=['q'=>null,'z'=>1];function &__get($n){return $this->d[$n];}} $a=new A;echo $a->q??5;$v=$a->z;$v=9;$w=[$a->z];$w[0]=8;echo $a->z;function f($x){$x=4;}f($a->z);echo $a->z;$m=match(true){default=>$a->z};$m=3;echo $a->z;$t=$a->z?:0;$t=6;foreach([$a->z] as $s){$s=7;}echo $a->z;function g($a){return $a->z;}$y=g($a);$y=2;echo $a->z;var_dump($a->q===null,is_null($a->q),$a?->q);"###,
        r###"511111bool(true)
bool(true)
NULL"###,
        0,
    );
}

#[test]
fn magic_get_written_through_d2() {
    check(
        r###"class A{private $d=['q'=>null];function &__get($n){return $this->d[$n];}} $a=new A;$b=clone $a;$c=$a;$z=$a->q;$a->q[]=1;var_dump($a,$b,$z);"###,
        r###"object(A)#1 (1) {
  ["d":"A":private]=>
  array(1) {
    ["q"]=>
    array(1) {
      [0]=>
      int(1)
    }
  }
}
object(A)#2 (1) {
  ["d":"A":private]=>
  array(1) {
    ["q"]=>
    NULL
  }
}
NULL"###,
        0,
    );
}

#[test]
fn magic_get_written_through_dim() {
    check(
        r###"class A{public $d=['x'=>[1],'n'=>1]; function &__get($n){echo "G";return $this->d[$n];} function __set($n,$v){echo "S";$this->d[$n]=$v;}} $a=new A; $a->x['k']['j']=2; echo json_encode($a->d);"###,
        r###"G{"x":{"0":1,"k":{"j":2}},"n":1}"###,
        0,
    );
}

#[test]
fn magic_get_written_through_fe() {
    check(
        r###"class A{public $d=['x'=>[1],'n'=>1]; function &__get($n){echo "G";return $this->d[$n];} function __set($n,$v){echo "S";$this->d[$n]=$v;}} $a=new A; foreach($a->x as &$v)$v=8; unset($v); echo json_encode($a->d);"###,
        r###"G{"x":[8],"n":1}"###,
        0,
    );
}

#[test]
fn magic_get_written_through_inc() {
    check(
        r###"class A{public $d=['x'=>[1],'n'=>1]; function &__get($n){echo "G";return $this->d[$n];} function __set($n,$v){echo "S";$this->d[$n]=$v;}} $a=new A; $a->x[0]++; echo json_encode($a->d);"###,
        r###"G{"x":[2],"n":1}"###,
        0,
    );
}

#[test]
fn magic_get_written_through_listr() {
    check(
        r###"class A{public $d=['x'=>[1],'n'=>1]; function &__get($n){echo "G";return $this->d[$n];} function __set($n,$v){echo "S";$this->d[$n]=$v;}} $a=new A; [$q]=$a->x; echo $q; $z=[&$a->x]; $z[0]=1; echo json_encode($a->d);"###,
        r###"G1G{"x":1,"n":1}"###,
        0,
    );
}

#[test]
fn magic_get_written_through_opdim() {
    check(
        r###"class A{public $d=['x'=>[1],'n'=>1]; function &__get($n){echo "G";return $this->d[$n];} function __set($n,$v){echo "S";$this->d[$n]=$v;}} $a=new A; $a->x[0].='z'; echo json_encode($a->d);"###,
        r###"G{"x":["1z"],"n":1}"###,
        0,
    );
}

#[test]
fn magic_get_written_through_push() {
    check(
        r###"class A{public $d=['x'=>[1],'n'=>1]; function &__get($n){echo "G";return $this->d[$n];} function __set($n,$v){echo "S";$this->d[$n]=$v;}} $a=new A; array_push($a->x,7); echo json_encode($a->d);"###,
        r###"G{"x":[1,7],"n":1}"###,
        0,
    );
}

#[test]
fn magic_get_written_through_r1() {
    check(
        r###"class A{private $d=['x'=>[1]]; function &__get($n){return $this->d[$n];}} $a=new A; $r=&$a->x; $r[]=2; $a->x[]=3; foreach($a->x as $v) echo $v;"###,
        r###"123"###,
        0,
    );
}

#[test]
fn magic_get_written_through_r2() {
    check(
        r###"class A{function __get($n){return 1;}} $a=new A; $b=2; $a->x=&$b; echo 'ok';"###,
        r###"Notice: Indirect modification of overloaded property A::$x has no effect in Command line code on line 1

Fatal error: Uncaught Error: Cannot assign by reference to overloaded object in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"###,
        255,
    );
}

#[test]
fn magic_get_written_through_r3() {
    check(
        r###"class A{private $v=1; function &__get($n){return $this->v;}} function inc(&$x){$x++;} $a=new A; inc($a->z); echo $a->z;"###,
        r###"2"###,
        0,
    );
}

#[test]
fn magic_get_written_through_retref() {
    check(
        r###"class A{public $d=['x'=>[1],'n'=>1]; function &__get($n){echo "G";return $this->d[$n];} function __set($n,$v){echo "S";$this->d[$n]=$v;}} $a=new A; function &g($a){return $a->x;} $r=&g($a); $r=1; echo json_encode($a->d);"###,
        r###"G{"x":1,"n":1}"###,
        0,
    );
}

#[test]
fn magic_get_written_through_sortb() {
    check(
        r###"class A{public $d=['x'=>[1],'n'=>1]; function &__get($n){echo "G";return $this->d[$n];} function __set($n,$v){echo "S";$this->d[$n]=$v;}} $a=new A; $a->d['x']=[3,1]; sort($a->x); echo json_encode($a->d);"###,
        r###"G{"x":[1,3],"n":1}"###,
        0,
    );
}

#[test]
fn magic_get_written_through_unset_() {
    check(
        r###"class A{public $d=['x'=>[1],'n'=>1]; function &__get($n){echo "G";return $this->d[$n];} function __set($n,$v){echo "S";$this->d[$n]=$v;}} $a=new A; unset($a->x[0]); echo json_encode($a->d);"###,
        r###"G{"x":[],"n":1}"###,
        0,
    );
}

#[test]
fn magic_get_written_through_unsetp() {
    check(
        r###"$a=new stdClass; unset($a->b->c); var_dump($a);"###,
        r###"object(stdClass)#1 (1) {
  ["b"]=>
  NULL
}"###,
        0,
    );
}

#[test]
fn reread_e2() {
    check(
        r###"class W{ public $g { get { var_export($this); return 1; } } } @var_export(new W);"###,
        r###"NULL\W::__set_state(array(
   'g' => 1,
))"###,
        0,
    );
}

#[test]
fn reread_g1() {
    check(
        r###"class L{ public array $list; function __construct(){ unset($this->list); } function &__get($n){ $this->list=[1]; return $this->list; } } $l=new L; $r=&$l->list; $r[]=3; echo json_encode($l->list),"\n"; $l=new L; array_push($l->list,5); echo json_encode($l->list),"\n";$l=new L;foreach($l->list as &$v)$v=9;unset($v);echo json_encode($l->list);$l=new L;sort($l->list);echo json_encode($l->list);"###,
        r###"[1,3]
[1,5]
[9][1]"###,
        0,
    );
}

#[test]
fn reread_g2() {
    check(
        r###"class L{ public int $i; private $d='7'; function __construct(){ unset($this->i); } function &__get($n){ return $this->d; } } $l=new L; $r=&$l->i; var_dump($r,$l);$r='abc';var_dump($l->i);"###,
        r###"int(7)
object(L)#1 (1) {
  ["i"]=>
  uninitialized(int)
  ["d":"L":private]=>
  &int(7)
}

Fatal error: Uncaught TypeError: Value of type string returned from L::__get() must be compatible with unset property L::$i of type int in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"###,
        255,
    );
}

#[test]
fn reread_gl1() {
    check(
        r###"$k=[];var_dump($GLOBALS[$k]??'d');var_dump(isset($GLOBALS[$k]));var_dump(empty($GLOBALS[$k]));"###,
        r###"Warning: Array to string conversion in Command line code on line 1
string(1) "d"

Warning: Array to string conversion in Command line code on line 1
bool(false)

Warning: Array to string conversion in Command line code on line 1
bool(true)"###,
        0,
    );
}

#[test]
fn reread_gl3() {
    check(
        r###"$k=5;$GLOBALS[$k]=7;var_dump($GLOBALS[$k],$GLOBALS[5]);$k=new stdClass;try{var_dump($GLOBALS[$k]??'d');}catch(Error $e){echo $e->getMessage();}"###,
        r###"int(7)
int(7)
Object of class stdClass could not be converted to string"###,
        0,
    );
}

#[test]
fn reread_o1() {
    check(
        r###"spl_autoload_register(function($c){echo $c;eval("class $c{const V=1;}");}); class A{ const C1=K1::V; static $s=K2::V; public $p=K3::V; const C2=K4::V; static $s2=K5::V; public $p2=K6::V; } new A;"###,
        r###"K1K4K3K6K2K5"###,
        0,
    );
}

#[test]
fn reread_p1() {
    check(
        r###"class A{ private int $n=0 { get => $this->n + 1; } } class B extends A{ function f(){ return $this->n; } } $b=new B; try{ var_dump($b->f()); }catch(Error $e){ echo $e->getMessage(),"\n"; } var_dump($b->n);"###,
        r###"Warning: Undefined property: B::$n in Command line code on line 1
NULL

Warning: Undefined property: B::$n in Command line code on line 1
NULL"###,
        0,
    );
}

#[test]
fn reread_p2() {
    check(
        r###"class A{ private int $n=0;private int $u;} class B extends A{ function f(){ return $this->n; } function g(){return $this->u;}} $b=new B; try{ var_dump($b->f(),$b->g()); }catch(Error $e){ echo $e->getMessage(),"\n"; } var_dump($b->n);$b->n++;var_dump($b);"###,
        r###"Warning: Undefined property: B::$n in Command line code on line 1

Warning: Undefined property: B::$u in Command line code on line 1
NULL
NULL

Warning: Undefined property: B::$n in Command line code on line 1
NULL

Deprecated: Creation of dynamic property B::$n is deprecated in Command line code on line 1

Warning: Undefined property: B::$n in Command line code on line 1
object(B)#1 (2) {
  ["n":"A":private]=>
  int(0)
  ["u":"A":private]=>
  uninitialized(int)
  ["n"]=>
  int(1)
}"###,
        0,
    );
}
