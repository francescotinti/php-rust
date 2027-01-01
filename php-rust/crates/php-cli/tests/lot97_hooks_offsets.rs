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
fn element_of_a_temporary() {
    check(
        r###"class A implements ArrayAccess{function offsetGet($o):mixed{return $this->r;}public $r;function offsetSet($o,$v):void{}function offsetExists($o):bool{return true;}function offsetUnset($o):void{}} $a=new A;foreach([5,null,[1,2]] as $r){$a->r=$r;try{$a[1][2]=3;}catch(Error $e){echo $e->getMessage(),"
";}try{unset($a[1][2]);}catch(Error $e){echo $e->getMessage(),"
";}try{$q=&$a[1][2];}catch(Error $e){echo $e->getMessage(),"
";}}"###,
        r###"Notice: Indirect modification of overloaded element of A has no effect in Command line code on line 1
Cannot use a scalar value as an array

Notice: Indirect modification of overloaded element of A has no effect in Command line code on line 2
Cannot unset offset in a non-array variable

Notice: Indirect modification of overloaded element of A has no effect in Command line code on line 3
Cannot use a scalar value as an array

Notice: Indirect modification of overloaded element of A has no effect in Command line code on line 1

Notice: Indirect modification of overloaded element of A has no effect in Command line code on line 2

Notice: Indirect modification of overloaded element of A has no effect in Command line code on line 3

Notice: Indirect modification of overloaded element of A has no effect in Command line code on line 1

Notice: Indirect modification of overloaded element of A has no effect in Command line code on line 2

Notice: Indirect modification of overloaded element of A has no effect in Command line code on line 3"###,
        0,
    );
}

#[test]
fn hooked_private_a() {
    check(
        r###"class A{private $p{get=>'A::get';} function r(){return $this->p;}} class B extends A{public $p{get=>'B::get';}} echo (new B)->r();"###,
        r###"A::get"###,
        0,
    );
}

#[test]
fn hooked_private_b() {
    check(
        r###"class A{private $p=1; function r(){return $this->p;}} class B extends A{public $p{get=>'B::get';}} echo (new B)->r();"###,
        r###"1"###,
        0,
    );
}

#[test]
fn hooked_private_c() {
    check(
        r###"class A{private $p{set{echo 'A::set';}} function w(){$this->p=3;}} class B extends A{public $p{set{echo 'B::set';}}} (new B)->w();"###,
        r###"A::set"###,
        0,
    );
}

#[test]
fn hooked_private_d() {
    check(
        r###"class A{private $p{get=>'A';} static function g($o){return $o->p;}} class B extends A{protected $p{get=>'B';}} class C2 extends A{public $p=7;} echo A::g(new B),A::g(new C2);"###,
        r###"AA"###,
        0,
    );
}

#[test]
fn hooked_private_e() {
    check(
        r###"class A{private $p=1{get{echo 'Ag';return $this->p;} set{echo 'As';$this->p=$value;}} function t(){$this->p=5;$this->p.='x';$this->p++;echo $this->p;var_dump(isset($this->p));var_dump(empty($this->p));}} class B extends A{public $p=2{get{echo 'Bg';return $this->p;} set{echo 'Bs';$this->p=$value;}}} $b=new B;try{$b->t();}catch(Error $e){echo $e->getMessage();} $b->p=9;echo $b->p; var_dump($b);"###,
        r###"AsAgAsAg
Deprecated: Increment on non-numeric string is deprecated, use str_increment() instead in Command line code on line 1
AsAg5yAgbool(true)
Agbool(false)
BsBg9object(B)#1 (2) {
  ["p":"A":private]=>
  string(2) "5y"
  ["p"]=>
  int(9)
}"###,
        0,
    );
}

#[test]
fn hooked_private_f() {
    check(
        r###"class A{private $p{get=>'A';} function v(){return get_object_vars($this);} function it(){foreach($this as $k=>$v)echo "$k=$v,";} function j(){return json_encode($this);}} class B extends A{public $p{get=>'B';}} class C extends A{public $p=3;} $b=new B;echo json_encode($b->v()),$b->it(),$b->j();$c=new C;echo json_encode($c->v()),$c->it(),$c->j(),$c->p;$c->p=4;echo $c->p;"###,
        r###"{"p":"A"}p=A,{"p":"B"}[]p=A,{"p":3}34"###,
        0,
    );
}

#[test]
fn hooked_private_g() {
    check(
        r###"class A{private $p=1;} class B extends A{public $p{get=>'B';}} $b=new B;echo $b->p;try{$b->p=3;}catch(Error $e){echo $e->getMessage();} var_dump($b);"###,
        r###"BProperty B::$p is read-onlyobject(B)#1 (1) {
  ["p":"A":private]=>
  int(1)
}"###,
        0,
    );
}

#[test]
fn hooked_private_h() {
    check(
        r###"class A{private $p=1;} class B extends A{public $p{set{echo 's';}}} $b=new B;$b->p=3;try{echo $b->p;}catch(Error $e){echo $e->getMessage();}"###,
        r###"sProperty B::$p is write-only"###,
        0,
    );
}

#[test]
fn hooked_private_i() {
    check(
        r###"class A{private $p{get=>'A'.$this->q();} function q(){return 'q';} function t(){return $this->p;}} class B extends A{public $p{get=>'B'.$this->t();}} echo (new B)->p;"###,
        r###"BAq"###,
        0,
    );
}

#[test]
fn hooked_private_k() {
    check(
        r###"class A{private array $p=[1]{&get{return $this->p;}} function t(){$this->p[]=2;return $this->p;}} class B extends A{public $p=7;} $b=new B;try{echo json_encode($b->t()),$b->p;}catch(Error $e){echo $e->getMessage();}"###,
        r###"[1,2]7"###,
        0,
    );
}

#[test]
fn hooked_private_n() {
    check(
        r###"class A{private $p=1{get=>$this->p*2;} function t(){return $this->p;}} class B extends A{} $b=new B;echo $b->t();try{echo $b->p;}catch(Error $e){echo $e->getMessage();}$b->p=4;echo $b->p,$b->t();"###,
        r###"2
Warning: Undefined property: B::$p in Command line code on line 1

Deprecated: Creation of dynamic property B::$p is deprecated in Command line code on line 1
42"###,
        0,
    );
}

#[test]
fn hooked_private_q() {
    check(
        r###"class A{private $p{get=>static::class.self::class;} function t(){return $this->p;}} class B extends A{public $p{get=>static::class.self::class;}} echo (new B)->t(),(new B)->p;"###,
        r###"BABB"###,
        0,
    );
}

#[test]
fn hooked_private_r() {
    check(
        r###"class A{private $p=1{get=>$this->p*2;}} class B extends A{function t(){$this->p=3;return $this->p;}} echo (new B)->t();"###,
        r###"Deprecated: Creation of dynamic property B::$p is deprecated in Command line code on line 1
3"###,
        0,
    );
}

#[test]
fn hooked_private_s() {
    check(
        r###"class A{private $p{get=>'A';}} class B extends A{} $b=new B;var_dump(isset($b->p));$r=&$b->p;unset($b->p);$b->p[]=1;echo json_encode($b);"###,
        r###"bool(false)

Deprecated: Creation of dynamic property B::$p is deprecated in Command line code on line 1

Deprecated: Creation of dynamic property B::$p is deprecated in Command line code on line 1
{"p":[1]}"###,
        0,
    );
}

#[test]
fn hooks_and_traits_e1() {
    check(
        r###"class A{public $a=1;public $v{get=>[new B];}public $w{set{}}protected $p=3{get=>$this->p*2;}} class B{private $q=1{get=>$this->q+1;}public int $un;} var_export(new A);var_export([1,'x'=>new B]);echo var_export(new B,true);"###,
        r###"\A::__set_state(array(
   'a' => 1,
   'v' => 
  array (
    0 => 
    \B::__set_state(array(
       'q' => 2,
    )),
  ),
   'p' => 6,
))array (
  0 => 1,
  'x' => 
  \B::__set_state(array(
     'q' => 2,
  )),
)\B::__set_state(array(
   'q' => 2,
))"###,
        0,
    );
}

#[test]
fn hooks_and_traits_e2() {
    check(
        r###"class A{public $v{get{throw new Exception('E');}}} try{var_export(new A);}catch(Exception $e){echo $e->getMessage();}"###,
        r###"E"###,
        0,
    );
}

#[test]
fn hooks_and_traits_e3() {
    check(
        r###"class A{public $me;public $v{get=>1;}} $a=new A;$o=new stdClass;$o->a=$a;$o->b=[1,$a];var_export($o);$a->me=$a;@var_export($a);"###,
        r###"(object) array(
   'a' => 
  \A::__set_state(array(
     'me' => NULL,
     'v' => 1,
  )),
   'b' => 
  array (
    0 => 1,
    1 => 
    \A::__set_state(array(
       'me' => NULL,
       'v' => 1,
    )),
  ),
)\A::__set_state(array(
   'me' => NULL,
   'v' => 1,
))"###,
        0,
    );
}

#[test]
fn hooks_and_traits_e4() {
    check(
        r###"class A{public $v{get=>1;}} $a=new A;$a=new ArrayObject([new A]);var_export($a);print_r(new A);"###,
        r###"\ArrayObject::__set_state(array(
   0 => 
  \A::__set_state(array(
     'v' => 1,
  )),
))A Object
(
)"###,
        0,
    );
}

#[test]
fn hooks_and_traits_g1() {
    check(
        r###"class A{public $b=2{get{yield 1;yield $this->b;yield 3;}} public $v{get{yield 1;return 9;}}} $a=new A;echo json_encode(iterator_to_array($a->b));$g=$a->v;foreach($g as $x);echo $g->getReturn();foreach($a->b as $k=>$x)echo $k,$x;"###,
        r###"[1,2,3]9011223"###,
        0,
    );
}

#[test]
fn hooks_and_traits_g2() {
    check(
        r###"class A{public $v{set{yield 1;}}} $a=new A;$a->v=1;echo 'k';"###,
        r###"Fatal error: Generator return type must be a supertype of Generator, void given in Command line code on line 1
Stack trace:
#0 {main}"###,
        255,
    );
}

#[test]
fn hooks_and_traits_g4() {
    check(
        r###"class A{public $b=[1]{get{yield from $this->b;}}} foreach((new A)->b as $x)echo $x;"###,
        r###"1"###,
        0,
    );
}

#[test]
fn hooks_and_traits_g5() {
    check(
        r###"class A{public $b=1{get{$this->b=5;yield $this->b;$f=function(){return gettype($this->b);};yield $f();}}} foreach((new A)->b as $x)echo $x;"###,
        r###"5object"###,
        0,
    );
}

#[test]
fn hooks_and_traits_n1() {
    check(
        r###"class A{public mixed $p;} class B extends A{public mixed $p{set{try{parent::$p::set(value:42);parent::$p::set(unk:1);}catch(Error $e){echo $e->getMessage();}}}} $b=new B;$b->p=1;echo $b->p;"###,
        r###"Unknown named parameter $unk42"###,
        0,
    );
}

#[test]
fn hooks_and_traits_n2() {
    check(
        r###"class A{public $p{set($q){$this->p=$q*2;}}} class B extends A{public $p{set{parent::$p::set(q:$value);}}} $b=new B;$b->p=4;echo $b->p;"###,
        r###"8"###,
        0,
    );
}

#[test]
fn hooks_and_traits_p1() {
    check(
        r###"var_dump(parent::$p::get());"###,
        r###"Fatal error: Cannot use "parent" when no class scope is active in Command line code on line 1
Stack trace:
#0 {main}"###,
        255,
    );
}

#[test]
fn hooks_and_traits_p2() {
    check(
        r###"function f(){var_dump(parent::$p::get());}"###,
        r###"Fatal error: Cannot use "parent" when no class scope is active in Command line code on line 1
Stack trace:
#0 {main}"###,
        255,
    );
}

#[test]
fn hooks_and_traits_p4() {
    check(
        r###"class B{public $x;} class C extends B{function f(){$f=parent::$x::set(...);}}"###,
        r###"Fatal error: Cannot create Closure for parent property hook call in Command line code on line 1
Stack trace:
#0 {main}"###,
        255,
    );
}

#[test]
fn hooks_and_traits_p5() {
    check(
        r###"class B{public $x;} class C extends B{public $y;public $x{set{$f=parent::$y::set(...);}}}"###,
        r###"Fatal error: Cannot create Closure for parent property hook call in Command line code on line 1
Stack trace:
#0 {main}"###,
        255,
    );
}

#[test]
fn hooks_and_traits_p6() {
    check(
        r###"class B{public $x;} class C extends B{public $x{set{$f=parent::$x::get(...);}}}"###,
        r###"Fatal error: Cannot create Closure for parent property hook call in Command line code on line 1
Stack trace:
#0 {main}"###,
        255,
    );
}

#[test]
fn hooks_and_traits_p8() {
    check(
        r###"class C{public $x{set{$f=parent::$x::set(...);}}}"###,
        r###"Fatal error: Cannot create Closure for parent property hook call in Command line code on line 1
Stack trace:
#0 {main}"###,
        255,
    );
}

#[test]
fn hooks_and_traits_t1() {
    check(
        r###"trait A{function a(){static $n=0;echo ++$n;}} trait B{use A;} trait C{use A;} class D{use B,C;} (new D)->a();(new D)->a();"###,
        r###"12"###,
        0,
    );
}

#[test]
fn hooks_and_traits_t2() {
    check(
        r###"trait A{function a(){echo 1;}} trait B{use A;} trait C{use A;function b(){}} class D{use B,C,A;} (new D)->a();"###,
        r###"1"###,
        0,
    );
}

#[test]
fn hooks_and_traits_t5() {
    check(
        r###"trait F{function t(){}} trait c{function t(){}} class bar{use F,c{c::t insteadof F;c::T insteadof F;}}"###,
        r###"Fatal error: Failed to evaluate a trait precedence (T). Method of trait F was defined to be excluded multiple times in Command line code on line 1
Stack trace:
#0 {main}"###,
        255,
    );
}

#[test]
fn hooks_and_traits_t7() {
    check(
        r###"trait A{function a(){return function(){return 4;};}} trait B{use A;} trait C{use A;} class D{use B,C;} echo (new D)->a()();"###,
        r###"4"###,
        0,
    );
}

#[test]
fn hooks_and_traits_u1() {
    check(
        r###"class T{public $v{get=>1;}public $a;} var_dump(unserialize('O:1:"T":2:{s:1:"a";i:1;s:1:"v";i:2;}'));var_dump(unserialize('a:1:{i:0;O:1:"T":1:{s:1:"v";i:2;}}'));"###,
        r###"Warning: unserialize(): Cannot unserialize value for virtual property T::$v in Command line code on line 1

Warning: unserialize(): Error at offset 31 of 36 bytes in Command line code on line 1
bool(false)

Warning: unserialize(): Cannot unserialize value for virtual property T::$v in Command line code on line 1

Warning: unserialize(): Error at offset 28 of 34 bytes in Command line code on line 1
bool(false)"###,
        0,
    );
}

#[test]
fn lone_reference_chunk() {
    check(
        r###"$x=3;$y=4;$w=5;$a=[&$x,&$y,'k'=>&$w];unset($x);unset($w);$r=array_chunk($a,2)[0];var_dump($r);"###,
        r###"array(2) {
  [0]=>
  int(3)
  [1]=>
  &int(4)
}"###,
        0,
    );
}

#[test]
fn lone_reference_comb() {
    check(
        r###"$x=3;$y=4;$w=5;$a=[&$x,&$y,'k'=>&$w];unset($x);unset($w);$r=array_combine([0,1,2],$a);var_dump($r);"###,
        r###"array(3) {
  [0]=>
  int(3)
  [1]=>
  &int(4)
  [2]=>
  int(5)
}"###,
        0,
    );
}

#[test]
fn lone_reference_diffa() {
    check(
        r###"$x=3;$y=4;$w=5;$a=[&$x,&$y,'k'=>&$w];unset($x);unset($w);$r=array_diff_assoc($a,[7=>5]);var_dump($r);"###,
        r###"array(3) {
  [0]=>
  int(3)
  [1]=>
  &int(4)
  ["k"]=>
  int(5)
}"###,
        0,
    );
}

#[test]
fn lone_reference_diffk() {
    check(
        r###"$x=3;$y=4;$w=5;$a=[&$x,&$y,'k'=>&$w];unset($x);unset($w);$r=array_diff_key($a,[7=>5]);var_dump($r);"###,
        r###"array(3) {
  [0]=>
  int(3)
  [1]=>
  &int(4)
  ["k"]=>
  int(5)
}"###,
        0,
    );
}

#[test]
fn lone_reference_fillk() {
    check(
        r###"$x=3;$y=4;$w=5;$a=[&$x,&$y,'k'=>&$w];unset($x);unset($w);$r=array_change_key_case($a);var_dump($r);"###,
        r###"array(3) {
  [0]=>
  int(3)
  [1]=>
  &int(4)
  ["k"]=>
  int(5)
}"###,
        0,
    );
}

#[test]
fn lone_reference_filter() {
    check(
        r###"$x=3;$y=4;$w=5;$a=[&$x,&$y,'k'=>&$w];unset($x);unset($w);$r=array_filter($a);var_dump($r);"###,
        r###"array(3) {
  [0]=>
  int(3)
  [1]=>
  &int(4)
  ["k"]=>
  int(5)
}"###,
        0,
    );
}

#[test]
fn lone_reference_filtercb() {
    check(
        r###"$x=3;$y=4;$w=5;$a=[&$x,&$y,'k'=>&$w];unset($x);unset($w);$r=array_filter($a,fn($x)=>true);var_dump($r);"###,
        r###"array(3) {
  [0]=>
  int(3)
  [1]=>
  &int(4)
  ["k"]=>
  int(5)
}"###,
        0,
    );
}

#[test]
fn lone_reference_flip() {
    check(
        r###"$x=3;$y=4;$w=5;$a=[&$x,&$y,'k'=>&$w];unset($x);unset($w);$r=array_replace([],$a);var_dump($r);"###,
        r###"array(3) {
  [0]=>
  int(3)
  [1]=>
  &int(4)
  ["k"]=>
  int(5)
}"###,
        0,
    );
}

#[test]
fn lone_reference_fr() {
    check(
        r###"$a=[1,0,2];foreach($a as &$v);$z=array_filter($a);$v=9;echo json_encode([$a,$z]);"###,
        r###"[[1,0,9],{"0":1,"2":9}]"###,
        0,
    );
}

#[test]
fn lone_reference_fr2() {
    check(
        r###"$a=[1,0,2];foreach($a as &$v){}unset($v);$z=array_slice($a,0);$z[0]=7;echo json_encode([$a,$z]);"###,
        r###"[[1,0,2],[7,0,2]]"###,
        0,
    );
}

#[test]
fn lone_reference_inter() {
    check(
        r###"$x=3;$y=4;$w=5;$a=[&$x,&$y,'k'=>&$w];unset($x);unset($w);$r=array_intersect($a,[3,4]);var_dump($r);"###,
        r###"array(2) {
  [0]=>
  int(3)
  [1]=>
  &int(4)
}"###,
        0,
    );
}

#[test]
fn lone_reference_interk() {
    check(
        r###"$x=3;$y=4;$w=5;$a=[&$x,&$y,'k'=>&$w];unset($x);unset($w);$r=array_intersect_key($a,[1,2,"k"=>1]);var_dump($r);"###,
        r###"array(3) {
  [0]=>
  int(3)
  [1]=>
  &int(4)
  ["k"]=>
  int(5)
}"###,
        0,
    );
}

#[test]
fn lone_reference_merge() {
    check(
        r###"$x=3;$y=4;$w=5;$a=[&$x,&$y,'k'=>&$w];unset($x);unset($w);$r=array_merge($a);var_dump($r);"###,
        r###"array(3) {
  [0]=>
  int(3)
  [1]=>
  &int(4)
  ["k"]=>
  int(5)
}"###,
        0,
    );
}

#[test]
fn lone_reference_merge2() {
    check(
        r###"$x=3;$y=4;$w=5;$a=[&$x,&$y,'k'=>&$w];unset($x);unset($w);$r=array_merge($a,["q"=>1]);var_dump($r);"###,
        r###"array(4) {
  [0]=>
  int(3)
  [1]=>
  &int(4)
  ["k"]=>
  int(5)
  ["q"]=>
  int(1)
}"###,
        0,
    );
}

#[test]
fn lone_reference_merge3() {
    check(
        r###"$x=3;$y=4;$w=5;$a=[&$x,&$y,'k'=>&$w];unset($x);unset($w);$r=array_merge([],$a);var_dump($r);"###,
        r###"array(3) {
  [0]=>
  int(3)
  [1]=>
  &int(4)
  ["k"]=>
  int(5)
}"###,
        0,
    );
}

#[test]
fn lone_reference_mr() {
    check(
        r###"$x=3;$y=4;$w=5;$a=[&$x,&$y,'k'=>&$w];unset($x);unset($w);$r=array_merge_recursive($a,[1]);var_dump($r);"###,
        r###"array(4) {
  [0]=>
  int(3)
  [1]=>
  &int(4)
  ["k"]=>
  int(5)
  [2]=>
  int(1)
}"###,
        0,
    );
}

#[test]
fn lone_reference_slice() {
    check(
        r###"$x=3;$y=4;$w=5;$a=[&$x,&$y,'k'=>&$w];unset($x);unset($w);$r=array_slice($a,0,2);var_dump($r);"###,
        r###"array(2) {
  [0]=>
  int(3)
  [1]=>
  &int(4)
}"###,
        0,
    );
}

#[test]
fn lone_reference_slicek() {
    check(
        r###"$x=3;$y=4;$w=5;$a=[&$x,&$y,'k'=>&$w];unset($x);unset($w);$r=array_slice($a,0,2,true);var_dump($r);"###,
        r###"array(2) {
  [0]=>
  int(3)
  [1]=>
  &int(4)
}"###,
        0,
    );
}

#[test]
fn lone_reference_uniq() {
    check(
        r###"$x=3;$y=4;$w=5;$a=[&$x,&$y,'k'=>&$w];unset($x);unset($w);$r=array_unique($a);var_dump($r);"###,
        r###"array(3) {
  [0]=>
  int(3)
  [1]=>
  &int(4)
  ["k"]=>
  int(5)
}"###,
        0,
    );
}

#[test]
fn offsets_array() {
    check(
        r###"$ks=[null,1.5,[],new stdClass,STDERR,'x',7];foreach($ks as $i=>$k){echo "--$i\n";foreach(['r'=>function()use($k){$c=[1,2];return $c[$k];},'i'=>function()use($k){$c=[1,2];return isset($c[$k]);},'q'=>function()use($k){$c=[1,2];return $c[$k]??'dflt';},'w'=>function()use($k){$c=[1,2];$c[$k]=1;return is_array($c)?count($c):$c;},'u'=>function()use($k){$c=[1,2];unset($c[$k]);return 'u';},'n'=>function()use($k){$c=[1,2];$c[$k][1]=1;return 'n';}] as $n=>$f)try{echo $n,' ';var_dump($f());}catch(Error $e){echo get_class($e),' ',$e->getMessage(),"\n";}}"###,
        r###"--0
r 
Deprecated: Using null as an array offset is deprecated, use an empty string instead in Command line code on line 1

Warning: Undefined array key "" in Command line code on line 1
NULL
i 
Deprecated: Using null as an array offset is deprecated, use an empty string instead in Command line code on line 1
bool(false)
q 
Deprecated: Using null as an array offset is deprecated, use an empty string instead in Command line code on line 1
string(4) "dflt"
w 
Deprecated: Using null as an array offset is deprecated, use an empty string instead in Command line code on line 1
int(3)
u string(1) "u"
n 
Deprecated: Using null as an array offset is deprecated, use an empty string instead in Command line code on line 1
string(1) "n"
--1
r 
Deprecated: Implicit conversion from float 1.5 to int loses precision in Command line code on line 1
int(2)
i 
Deprecated: Implicit conversion from float 1.5 to int loses precision in Command line code on line 1
bool(true)
q 
Deprecated: Implicit conversion from float 1.5 to int loses precision in Command line code on line 1
int(2)
w 
Deprecated: Implicit conversion from float 1.5 to int loses precision in Command line code on line 1
int(2)
u 
Deprecated: Implicit conversion from float 1.5 to int loses precision in Command line code on line 1
string(1) "u"
n 
Deprecated: Implicit conversion from float 1.5 to int loses precision in Command line code on line 1
Error Cannot use a scalar value as an array
--2
r TypeError Cannot access offset of type array on array
i TypeError Cannot access offset of type array in isset or empty
q TypeError Cannot access offset of type array on array
w TypeError Cannot access offset of type array on array
u TypeError Cannot unset offset of type array on array
n TypeError Cannot access offset of type array on array
--3
r TypeError Cannot access offset of type stdClass on array
i TypeError Cannot access offset of type stdClass in isset or empty
q TypeError Cannot access offset of type stdClass on array
w TypeError Cannot access offset of type stdClass on array
u TypeError Cannot unset offset of type stdClass on array
n TypeError Cannot access offset of type stdClass on array
--4
r 
Warning: Resource ID#3 used as offset, casting to integer (3) in Command line code on line 1

Warning: Undefined array key 3 in Command line code on line 1
NULL
i 
Warning: Resource ID#3 used as offset, casting to integer (3) in Command line code on line 1
bool(false)
q 
Warning: Resource ID#3 used as offset, casting to integer (3) in Command line code on line 1
string(4) "dflt"
w 
Warning: Resource ID#3 used as offset, casting to integer (3) in Command line code on line 1
int(3)
u 
Warning: Resource ID#3 used as offset, casting to integer (3) in Command line code on line 1
string(1) "u"
n 
Warning: Resource ID#3 used as offset, casting to integer (3) in Command line code on line 1
string(1) "n"
--5
r 
Warning: Undefined array key "x" in Command line code on line 1
NULL
i bool(false)
q string(4) "dflt"
w int(3)
u string(1) "u"
n string(1) "n"
--6
r 
Warning: Undefined array key 7 in Command line code on line 1
NULL
i bool(false)
q string(4) "dflt"
w int(3)
u string(1) "u"
n string(1) "n""###,
        0,
    );
}

#[test]
fn offsets_no() {
    check(
        r###"$ks=[null,1.5,[],new stdClass,STDERR,'x',7];foreach($ks as $i=>$k){echo "--$i\n";foreach(['r'=>function()use($k){$c=false;return $c[$k];},'i'=>function()use($k){$c=false;return isset($c[$k]);},'q'=>function()use($k){$c=false;return $c[$k]??'dflt';},'w'=>function()use($k){$c=false;$c[$k]=1;return is_array($c)?count($c):$c;},'u'=>function()use($k){$c=false;unset($c[$k]);return 'u';},'n'=>function()use($k){$c=false;$c[$k][1]=1;return 'n';}] as $n=>$f)try{echo $n,' ';var_dump($f());}catch(Error $e){echo get_class($e),' ',$e->getMessage(),"\n";}}"###,
        r###"--0
r 
Warning: Trying to access array offset on false in Command line code on line 1
NULL
i bool(false)
q string(4) "dflt"
w 
Deprecated: Automatic conversion of false to array is deprecated in Command line code on line 1

Deprecated: Using null as an array offset is deprecated, use an empty string instead in Command line code on line 1
int(1)
u 
Deprecated: Automatic conversion of false to array is deprecated in Command line code on line 1
string(1) "u"
n 
Deprecated: Automatic conversion of false to array is deprecated in Command line code on line 1

Deprecated: Using null as an array offset is deprecated, use an empty string instead in Command line code on line 1
string(1) "n"
--1
r 
Warning: Trying to access array offset on false in Command line code on line 1
NULL
i bool(false)
q string(4) "dflt"
w 
Deprecated: Automatic conversion of false to array is deprecated in Command line code on line 1

Deprecated: Implicit conversion from float 1.5 to int loses precision in Command line code on line 1
int(1)
u 
Deprecated: Automatic conversion of false to array is deprecated in Command line code on line 1
string(1) "u"
n 
Deprecated: Automatic conversion of false to array is deprecated in Command line code on line 1

Deprecated: Implicit conversion from float 1.5 to int loses precision in Command line code on line 1
string(1) "n"
--2
r 
Warning: Trying to access array offset on false in Command line code on line 1
NULL
i bool(false)
q string(4) "dflt"
w 
Deprecated: Automatic conversion of false to array is deprecated in Command line code on line 1
TypeError Cannot access offset of type array on array
u 
Deprecated: Automatic conversion of false to array is deprecated in Command line code on line 1
string(1) "u"
n 
Deprecated: Automatic conversion of false to array is deprecated in Command line code on line 1
TypeError Cannot access offset of type array on array
--3
r 
Warning: Trying to access array offset on false in Command line code on line 1
NULL
i bool(false)
q string(4) "dflt"
w 
Deprecated: Automatic conversion of false to array is deprecated in Command line code on line 1
TypeError Cannot access offset of type stdClass on array
u 
Deprecated: Automatic conversion of false to array is deprecated in Command line code on line 1
string(1) "u"
n 
Deprecated: Automatic conversion of false to array is deprecated in Command line code on line 1
TypeError Cannot access offset of type stdClass on array
--4
r 
Warning: Trying to access array offset on false in Command line code on line 1
NULL
i bool(false)
q string(4) "dflt"
w 
Deprecated: Automatic conversion of false to array is deprecated in Command line code on line 1

Warning: Resource ID#3 used as offset, casting to integer (3) in Command line code on line 1
int(1)
u 
Deprecated: Automatic conversion of false to array is deprecated in Command line code on line 1
string(1) "u"
n 
Deprecated: Automatic conversion of false to array is deprecated in Command line code on line 1

Warning: Resource ID#3 used as offset, casting to integer (3) in Command line code on line 1
string(1) "n"
--5
r 
Warning: Trying to access array offset on false in Command line code on line 1
NULL
i bool(false)
q string(4) "dflt"
w 
Deprecated: Automatic conversion of false to array is deprecated in Command line code on line 1
int(1)
u 
Deprecated: Automatic conversion of false to array is deprecated in Command line code on line 1
string(1) "u"
n 
Deprecated: Automatic conversion of false to array is deprecated in Command line code on line 1
string(1) "n"
--6
r 
Warning: Trying to access array offset on false in Command line code on line 1
NULL
i bool(false)
q string(4) "dflt"
w 
Deprecated: Automatic conversion of false to array is deprecated in Command line code on line 1
int(1)
u 
Deprecated: Automatic conversion of false to array is deprecated in Command line code on line 1
string(1) "u"
n 
Deprecated: Automatic conversion of false to array is deprecated in Command line code on line 1
string(1) "n""###,
        0,
    );
}

#[test]
fn offsets_nul() {
    check(
        r###"$ks=[null,1.5,[],new stdClass,STDERR,'x',7];foreach($ks as $i=>$k){echo "--$i\n";foreach(['r'=>function()use($k){$c=null;return $c[$k];},'i'=>function()use($k){$c=null;return isset($c[$k]);},'q'=>function()use($k){$c=null;return $c[$k]??'dflt';},'w'=>function()use($k){$c=null;$c[$k]=1;return is_array($c)?count($c):$c;},'u'=>function()use($k){$c=null;unset($c[$k]);return 'u';},'n'=>function()use($k){$c=null;$c[$k][1]=1;return 'n';}] as $n=>$f)try{echo $n,' ';var_dump($f());}catch(Error $e){echo get_class($e),' ',$e->getMessage(),"\n";}}"###,
        r###"--0
r 
Warning: Trying to access array offset on null in Command line code on line 1
NULL
i bool(false)
q string(4) "dflt"
w 
Deprecated: Using null as an array offset is deprecated, use an empty string instead in Command line code on line 1
int(1)
u string(1) "u"
n 
Deprecated: Using null as an array offset is deprecated, use an empty string instead in Command line code on line 1
string(1) "n"
--1
r 
Warning: Trying to access array offset on null in Command line code on line 1
NULL
i bool(false)
q string(4) "dflt"
w 
Deprecated: Implicit conversion from float 1.5 to int loses precision in Command line code on line 1
int(1)
u string(1) "u"
n 
Deprecated: Implicit conversion from float 1.5 to int loses precision in Command line code on line 1
string(1) "n"
--2
r 
Warning: Trying to access array offset on null in Command line code on line 1
NULL
i bool(false)
q string(4) "dflt"
w TypeError Cannot access offset of type array on array
u string(1) "u"
n TypeError Cannot access offset of type array on array
--3
r 
Warning: Trying to access array offset on null in Command line code on line 1
NULL
i bool(false)
q string(4) "dflt"
w TypeError Cannot access offset of type stdClass on array
u string(1) "u"
n TypeError Cannot access offset of type stdClass on array
--4
r 
Warning: Trying to access array offset on null in Command line code on line 1
NULL
i bool(false)
q string(4) "dflt"
w 
Warning: Resource ID#3 used as offset, casting to integer (3) in Command line code on line 1
int(1)
u string(1) "u"
n 
Warning: Resource ID#3 used as offset, casting to integer (3) in Command line code on line 1
string(1) "n"
--5
r 
Warning: Trying to access array offset on null in Command line code on line 1
NULL
i bool(false)
q string(4) "dflt"
w int(1)
u string(1) "u"
n string(1) "n"
--6
r 
Warning: Trying to access array offset on null in Command line code on line 1
NULL
i bool(false)
q string(4) "dflt"
w int(1)
u string(1) "u"
n string(1) "n""###,
        0,
    );
}

#[test]
fn offsets_num() {
    check(
        r###"$ks=[null,1.5,[],new stdClass,STDERR,'x',7];foreach($ks as $i=>$k){echo "--$i\n";foreach(['r'=>function()use($k){$c=5;return $c[$k];},'i'=>function()use($k){$c=5;return isset($c[$k]);},'q'=>function()use($k){$c=5;return $c[$k]??'dflt';},'w'=>function()use($k){$c=5;$c[$k]=1;return is_array($c)?count($c):$c;},'u'=>function()use($k){$c=5;unset($c[$k]);return 'u';},'n'=>function()use($k){$c=5;$c[$k][1]=1;return 'n';}] as $n=>$f)try{echo $n,' ';var_dump($f());}catch(Error $e){echo get_class($e),' ',$e->getMessage(),"\n";}}"###,
        r###"--0
r 
Warning: Trying to access array offset on int in Command line code on line 1
NULL
i bool(false)
q string(4) "dflt"
w Error Cannot use a scalar value as an array
u Error Cannot unset offset in a non-array variable
n Error Cannot use a scalar value as an array
--1
r 
Warning: Trying to access array offset on int in Command line code on line 1
NULL
i bool(false)
q string(4) "dflt"
w Error Cannot use a scalar value as an array
u Error Cannot unset offset in a non-array variable
n Error Cannot use a scalar value as an array
--2
r 
Warning: Trying to access array offset on int in Command line code on line 1
NULL
i bool(false)
q string(4) "dflt"
w Error Cannot use a scalar value as an array
u Error Cannot unset offset in a non-array variable
n Error Cannot use a scalar value as an array
--3
r 
Warning: Trying to access array offset on int in Command line code on line 1
NULL
i bool(false)
q string(4) "dflt"
w Error Cannot use a scalar value as an array
u Error Cannot unset offset in a non-array variable
n Error Cannot use a scalar value as an array
--4
r 
Warning: Trying to access array offset on int in Command line code on line 1
NULL
i bool(false)
q string(4) "dflt"
w Error Cannot use a scalar value as an array
u Error Cannot unset offset in a non-array variable
n Error Cannot use a scalar value as an array
--5
r 
Warning: Trying to access array offset on int in Command line code on line 1
NULL
i bool(false)
q string(4) "dflt"
w Error Cannot use a scalar value as an array
u Error Cannot unset offset in a non-array variable
n Error Cannot use a scalar value as an array
--6
r 
Warning: Trying to access array offset on int in Command line code on line 1
NULL
i bool(false)
q string(4) "dflt"
w Error Cannot use a scalar value as an array
u Error Cannot unset offset in a non-array variable
n Error Cannot use a scalar value as an array"###,
        0,
    );
}

#[test]
fn offsets_obj() {
    check(
        r###"$ks=[null,1.5,[],new stdClass,STDERR,'x',7];foreach($ks as $i=>$k){echo "--$i\n";foreach(['r'=>function()use($k){$c=new stdClass;return $c[$k];},'i'=>function()use($k){$c=new stdClass;return isset($c[$k]);},'q'=>function()use($k){$c=new stdClass;return $c[$k]??'dflt';},'w'=>function()use($k){$c=new stdClass;$c[$k]=1;return is_array($c)?count($c):$c;},'u'=>function()use($k){$c=new stdClass;unset($c[$k]);return 'u';},'n'=>function()use($k){$c=new stdClass;$c[$k][1]=1;return 'n';}] as $n=>$f)try{echo $n,' ';var_dump($f());}catch(Error $e){echo get_class($e),' ',$e->getMessage(),"\n";}}"###,
        r###"--0
r Error Cannot use object of type stdClass as array
i Error Cannot use object of type stdClass as array
q Error Cannot use object of type stdClass as array
w Error Cannot use object of type stdClass as array
u Error Cannot use object of type stdClass as array
n Error Cannot use object of type stdClass as array
--1
r Error Cannot use object of type stdClass as array
i Error Cannot use object of type stdClass as array
q Error Cannot use object of type stdClass as array
w Error Cannot use object of type stdClass as array
u Error Cannot use object of type stdClass as array
n Error Cannot use object of type stdClass as array
--2
r Error Cannot use object of type stdClass as array
i Error Cannot use object of type stdClass as array
q Error Cannot use object of type stdClass as array
w Error Cannot use object of type stdClass as array
u Error Cannot use object of type stdClass as array
n Error Cannot use object of type stdClass as array
--3
r Error Cannot use object of type stdClass as array
i Error Cannot use object of type stdClass as array
q Error Cannot use object of type stdClass as array
w Error Cannot use object of type stdClass as array
u Error Cannot use object of type stdClass as array
n Error Cannot use object of type stdClass as array
--4
r Error Cannot use object of type stdClass as array
i Error Cannot use object of type stdClass as array
q Error Cannot use object of type stdClass as array
w Error Cannot use object of type stdClass as array
u Error Cannot use object of type stdClass as array
n Error Cannot use object of type stdClass as array
--5
r Error Cannot use object of type stdClass as array
i Error Cannot use object of type stdClass as array
q Error Cannot use object of type stdClass as array
w Error Cannot use object of type stdClass as array
u Error Cannot use object of type stdClass as array
n Error Cannot use object of type stdClass as array
--6
r Error Cannot use object of type stdClass as array
i Error Cannot use object of type stdClass as array
q Error Cannot use object of type stdClass as array
w Error Cannot use object of type stdClass as array
u Error Cannot use object of type stdClass as array
n Error Cannot use object of type stdClass as array"###,
        0,
    );
}

#[test]
fn offsets_yes() {
    check(
        r###"$ks=[null,1.5,[],new stdClass,STDERR,'x',7];foreach($ks as $i=>$k){echo "--$i\n";foreach(['r'=>function()use($k){$c=true;return $c[$k];},'i'=>function()use($k){$c=true;return isset($c[$k]);},'q'=>function()use($k){$c=true;return $c[$k]??'dflt';},'w'=>function()use($k){$c=true;$c[$k]=1;return is_array($c)?count($c):$c;},'u'=>function()use($k){$c=true;unset($c[$k]);return 'u';},'n'=>function()use($k){$c=true;$c[$k][1]=1;return 'n';}] as $n=>$f)try{echo $n,' ';var_dump($f());}catch(Error $e){echo get_class($e),' ',$e->getMessage(),"\n";}}"###,
        r###"--0
r 
Warning: Trying to access array offset on true in Command line code on line 1
NULL
i bool(false)
q string(4) "dflt"
w Error Cannot use a scalar value as an array
u Error Cannot unset offset in a non-array variable
n Error Cannot use a scalar value as an array
--1
r 
Warning: Trying to access array offset on true in Command line code on line 1
NULL
i bool(false)
q string(4) "dflt"
w Error Cannot use a scalar value as an array
u Error Cannot unset offset in a non-array variable
n Error Cannot use a scalar value as an array
--2
r 
Warning: Trying to access array offset on true in Command line code on line 1
NULL
i bool(false)
q string(4) "dflt"
w Error Cannot use a scalar value as an array
u Error Cannot unset offset in a non-array variable
n Error Cannot use a scalar value as an array
--3
r 
Warning: Trying to access array offset on true in Command line code on line 1
NULL
i bool(false)
q string(4) "dflt"
w Error Cannot use a scalar value as an array
u Error Cannot unset offset in a non-array variable
n Error Cannot use a scalar value as an array
--4
r 
Warning: Trying to access array offset on true in Command line code on line 1
NULL
i bool(false)
q string(4) "dflt"
w Error Cannot use a scalar value as an array
u Error Cannot unset offset in a non-array variable
n Error Cannot use a scalar value as an array
--5
r 
Warning: Trying to access array offset on true in Command line code on line 1
NULL
i bool(false)
q string(4) "dflt"
w Error Cannot use a scalar value as an array
u Error Cannot unset offset in a non-array variable
n Error Cannot use a scalar value as an array
--6
r 
Warning: Trying to access array offset on true in Command line code on line 1
NULL
i bool(false)
q string(4) "dflt"
w Error Cannot use a scalar value as an array
u Error Cannot unset offset in a non-array variable
n Error Cannot use a scalar value as an array"###,
        0,
    );
}

#[test]
fn sent_arguments_q1() {
    check(
        r###"class H{function run($args){if(count($args)>1)return call_user_func_array([$this,'h'],array_slice($args,0,1));return call_user_func_array([$this,'h'],$args);} function h(&$q){$q->x=1;echo get_class($q);}} #[AllowDynamicProperties] class Q{function f(){$h=new H;$h->run(array(&$this));$h->run([&$this,2]);$h->run([&$this]);var_dump($this);}} (new Q)->f();"###,
        r###"QQQobject(Q)#1 (1) {
  ["x"]=>
  int(1)
}"###,
        0,
    );
}

#[test]
fn sent_arguments_q2() {
    check(
        r###"class Q{function f(){$a=[&$this];$a[0]=5;var_dump(get_class($this),$a);g($this);var_dump(get_class($this));foreach([&$this] as &$z){$z=1;}var_dump(get_class($this));}} function g(&$r){$r=7;} (new Q)->f();"###,
        r###"string(1) "Q"
array(1) {
  [0]=>
  int(5)
}
string(1) "Q"
string(1) "Q""###,
        0,
    );
}

#[test]
fn sent_arguments_q3() {
    check(
        r###"class Q{function f(){$a=['k'=>&$this];$b=&$a['k'];var_dump($a);$c=$a;$b=3;var_dump($a,$c);}} (new Q)->f();"###,
        r###"array(1) {
  ["k"]=>
  &object(Q)#1 (0) {
  }
}
array(1) {
  ["k"]=>
  &int(3)
}
array(1) {
  ["k"]=>
  &int(3)
}"###,
        0,
    );
}

#[test]
fn sent_arguments_q4() {
    check(
        r###"function ref(&$r){var_dump($r);} class Q{function f(){$a=[&$this];call_user_func_array('ref',$a);$b=$a;call_user_func_array('ref',$b);call_user_func_array('ref',array_merge($a));call_user_func_array('ref',array_slice($a,0));call_user_func_array('ref',array_values($a));}} (new Q)->f();"###,
        r###"object(Q)#1 (0) {
}
object(Q)#1 (0) {
}

Warning: ref(): Argument #1 ($r) must be passed by reference, value given in Command line code on line 1
object(Q)#1 (0) {
}

Warning: ref(): Argument #1 ($r) must be passed by reference, value given in Command line code on line 1
object(Q)#1 (0) {
}
object(Q)#1 (0) {
}"###,
        0,
    );
}

#[test]
fn sent_arguments_a() {
    check(
        r###"function r(&$x){} $v=1;$a=[&$v,2];unset($v);call_user_func_array('r',array_slice($a,0,1));echo 'ok';"###,
        r###"ok"###,
        0,
    );
}

#[test]
fn sent_arguments_b() {
    check(
        r###"function r(&$x){} $v=1;$a=[&$v,2];unset($v);$n=0;call_user_func_array('r',array_slice($a,$n,1));echo 'ok';"###,
        r###"Warning: r(): Argument #1 ($x) must be passed by reference, value given in Command line code on line 1
ok"###,
        0,
    );
}

#[test]
fn sent_arguments_d() {
    check(
        r###"function r(&$x){} $v=1;$a=[&$v,2];unset($v);call_user_func_array('r',\array_slice($a,0,1));echo 'ok';"###,
        r###"ok"###,
        0,
    );
}

#[test]
fn sent_arguments_e() {
    check(
        r###"namespace N;function r(&$x){} $v=1;$a=[&$v,2];unset($v);call_user_func_array('N\\r',array_slice($a,0,1));\call_user_func_array('N\\r',array_slice($a,0,1));\call_user_func_array('N\\r',\array_slice($a,0,1));echo 'ok';"###,
        r###"Warning: N\r(): Argument #1 ($x) must be passed by reference, value given in Command line code on line 1

Warning: N\r(): Argument #1 ($x) must be passed by reference, value given in Command line code on line 1
ok"###,
        0,
    );
}

#[test]
fn sent_arguments_f() {
    check(
        r###"function r(&$x){} $v=1;$a=[&$v,2];unset($v);call_user_func_array('r',array_slice($a,0,-1));call_user_func_array('r',array_slice($a,0,null));call_user_func_array('r',array_slice($a,-2,1));echo 'ok';"###,
        r###"Warning: r(): Argument #1 ($x) must be passed by reference, value given in Command line code on line 1
ok"###,
        0,
    );
}

#[test]
fn sent_arguments_g() {
    check(
        r###"try{call_user_func_array('strlen',array_slice(5,0,1));}catch(Error $e){echo $e->getMessage(),$e->getTraceAsString();}echo call_user_func_array('max',array_slice(['a'=>1,2,3],1,2));"###,
        r###"call_user_func_array(): Argument #2 ($args) must be of type array, int given#0 {main}3"###,
        0,
    );
}
