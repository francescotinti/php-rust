//! S-195, lot 96: tables of enum values, constant expressions on objects, string sorts of objects, traces of by-reference
//! builtins, shutdown functions, recursive static initialisers, namespaced constants, `++$this`, reflection constructors.
//! Expected output and exit code = PHP 8.5.7.
//! Generato con assistenza AI (Claude Opus 5.6).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn enum_tables_that_stand() {
    check(
        r###"enum S:string{ case A="a"; case B=self::A->value."b"; const D=self::A; static function f(){ return self::from("ab"); } } var_dump(S::f(),S::B,S::D,S::tryFrom("zz"));
enum L:int{ case A=1<<1; case B=L2::X->value+1; } enum L2:int{ case X=5; } var_dump(L::from(6),L::cases());
interface HasC{ const Q=9; } enum W:int implements HasC{ case A=self::Q; case B=10; } var_dump(W::from(9)); var_dump(W::from("10"));
enum P{ case A; case B; } var_dump(P::A===P::A, P::cases()[1]);
enum E0:int{} var_dump(E0::cases(), E0::tryFrom(1));
enum R:int{ case A=S2::V; } class S2{ const V=3; } var_dump(R::A->value); foreach([1,2] as $i) var_dump(R::tryFrom($i)); echo json_encode([R::A,S::B]),"\n"; var_dump(unserialize(serialize(L::B))===L::B); var_dump(match(L::B){ L::A=>1, L::B=>2 });"###,
        r###"enum(S::B)
enum(S::B)
enum(S::A)
NULL
enum(L::B)
array(2) {
  [0]=>
  enum(L::A)
  [1]=>
  enum(L::B)
}
enum(W::A)
enum(W::B)
bool(true)
enum(P::B)
array(0) {
}
NULL
int(3)
NULL
NULL
[3,"ab"]
bool(true)
int(2)"###,
        0,
    );
}

#[test]
fn enum_value_that_cannot_be_had() {
    check(
        r###"enum F:int{ case A=NOPE; case C=3; } function t($f){ try{ var_dump($f()); }catch(Throwable $e){ echo get_class($e),": ",$e->getMessage(),"\n"; } } t(fn()=>F::A); t(fn()=>F::C); t(fn()=>F::from(3)); t(fn()=>F::tryFrom(9)); t(fn()=>F::cases());"###,
        r###"Error: Undefined constant "NOPE"
Error: Undefined constant "NOPE"
Error: Undefined constant "NOPE"
Error: Undefined constant "NOPE"
Error: Undefined constant "NOPE""###,
        0,
    );
}

#[test]
fn enum_value_of_the_wrong_type() {
    check(
        r###"const V="x"; enum F:int{ case A=V; case C=3; } function t($f){ try{ var_dump($f()); }catch(Throwable $e){ echo get_class($e),": ",$e->getMessage(),"\n"; } } t(fn()=>F::A); t(fn()=>F::A); t(fn()=>F::C); t(fn()=>F::from(3)); t(fn()=>F::tryFrom(9)); t(fn()=>F::cases());"###,
        r###"TypeError: Enum case type string does not match enum backing type int
TypeError: Enum case type string does not match enum backing type int
TypeError: Enum case type string does not match enum backing type int
TypeError: Enum case type string does not match enum backing type int
TypeError: Enum case type string does not match enum backing type int
array(2) {
  [0]=>
  enum(F::A)
  [1]=>
  enum(F::C)
}"###,
        0,
    );
}

#[test]
fn enum_values_duplicated() {
    check(
        r###"const V=1; enum F:int{ case A=V; case B=2-1; case C=3; const X=5; static function s(){return 1;} function i(){return 2;} } function t($f){ try{ var_dump($f()); }catch(Throwable $e){ echo get_class($e),": ",$e->getMessage(),"\n"; } } t(fn()=>F::A); t(fn()=>F::A->value); t(fn()=>F::C); t(fn()=>F::from(1)); t(fn()=>F::tryFrom(9)); t(fn()=>F::cases()); t(fn()=>F::s()); t(fn()=>F::C->i()); t(fn()=>constant('F::A')); t(fn()=>(new ReflectionEnum('F'))->getCases()[0]->getBackingValue()); t(fn()=>unserialize('E:3:"F:A";')); t(fn()=>F::A instanceof F);"###,
        r###"Error: Duplicate value in enum F for cases A and B
Error: Duplicate value in enum F for cases A and B
Error: Duplicate value in enum F for cases A and B
Error: Duplicate value in enum F for cases A and B
Error: Duplicate value in enum F for cases A and B
array(3) {
  [0]=>
  enum(F::A)
  [1]=>
  enum(F::B)
  [2]=>
  enum(F::C)
}
int(1)
Error: Duplicate value in enum F for cases A and B
enum(F::A)
int(1)
enum(F::A)
Error: Duplicate value in enum F for cases A and B"###,
        0,
    );
}

#[test]
fn constant_expression_brackets_on_objects() {
    check(
        r###"const O=new ArrayObject(["a"=>1]); function f($x=O["a"]){ return $x; } try{ var_dump(f()); }catch(Error $e){ echo $e->getMessage(),"\n"; } class C{ const X=O["a"]; public $p=O["a"]; } try{ echo C::X; }catch(Error $e){ echo $e->getMessage(),"\n"; } try{ new C; }catch(Error $e){ echo $e->getMessage(),"\n"; } function h(){ static $s=O["a"]; return $s; } try{ var_dump(h()); }catch(Error $e){ echo $e->getMessage(),"\n"; } const S="abc"; const SS=S[1]; var_dump(SS); const N=null; const NN=N["x"]; var_dump(NN);"###,
        r###"Cannot use [] on objects in constant expression
Cannot use [] on objects in constant expression
Cannot use [] on objects in constant expression
int(1)
string(1) "b"

Warning: Trying to access array offset on null in Command line code on line 1
NULL"###,
        0,
    );
}

#[test]
fn constant_expression_operands() {
    check(
        r###"class AO implements ArrayAccess{ function offsetGet($o):mixed{return 1;} function offsetSet($o,$v):void{} function offsetExists($o):bool{return true;} function offsetUnset($o):void{} }
function t($f){ try{ var_dump($f()); }catch(Throwable $e){ echo get_class($e),": ",$e->getMessage(),"\n"; } }
const ARR=["a"=>["b"=>[1,2]],"s"=>"xyz"]; class C{ const X=ARR["a"]["b"][1]; const Y=ARR["s"][0]; const Z=ARR["no"]??7; const W=ARR["a"]["zz"]["q"]??8; const SP=[...ARR["a"]["b"],...[3]]; public $p=ARR["a"]["b"]; public $q=[...self::SP,9]; static $st=ARR["s"][2]; }
t(fn()=>[C::X,C::Y,C::Z,C::W,C::SP,(new C)->p,(new C)->q,C::$st]);
const OB=new AO; class K{ const A=OB["x"]??1; const B=[...OB]; const F=OB["x"]["y"]; static $s=OB["x"]; } t(fn()=>K::A); t(fn()=>K::B); t(fn()=>K::F); t(fn()=>K::$s);
#[Attribute] class At{ function __construct(public $v){} } #[At(OB["x"])] class AU{} t(fn()=>(new ReflectionClass("AU"))->getAttributes()[0]->newInstance()); t(fn()=>(new ReflectionClass("AU"))->getAttributes()[0]->getArguments());
function d($a=ARR["a"],$b=[1][0]){ return $a["b"][0].$b; } t(fn()=>d());  function st(){ static $a=OB["x"]; static $b=[...new ArrayIterator([1])]; return [$a,$b]; } t(fn()=>st()); $cl=fn($z=OB["q"])=>$z; t(fn()=>$cl()); t(fn()=>$cl(4));
class Foo{ static function __callStatic($n,$a){return $n;} static function re(){return "re";} function g($x=self::re(...),$y=strlen(...)){ return $x().$y("abc"); } } t(fn()=>(new Foo)->g()); const CL=Foo::re(...); t(fn()=>(CL)()); t(fn()=>(Foo::dyn(...))());"###,
        r###"array(8) {
  [0]=>
  int(2)
  [1]=>
  string(1) "x"
  [2]=>
  int(7)
  [3]=>
  int(8)
  [4]=>
  array(3) {
    [0]=>
    int(1)
    [1]=>
    int(2)
    [2]=>
    int(3)
  }
  [5]=>
  array(2) {
    [0]=>
    int(1)
    [1]=>
    int(2)
  }
  [6]=>
  array(4) {
    [0]=>
    int(1)
    [1]=>
    int(2)
    [2]=>
    int(3)
    [3]=>
    int(9)
  }
  [7]=>
  string(1) "z"
}
Error: Cannot use [] on objects in constant expression
Error: Only arrays can be unpacked in constant expression
Error: Cannot use [] on objects in constant expression
Error: Cannot use [] on objects in constant expression
Error: Cannot use [] on objects in constant expression
Error: Cannot use [] on objects in constant expression
string(2) "11"
array(2) {
  [0]=>
  int(1)
  [1]=>
  array(1) {
    [0]=>
    int(1)
  }
}
Error: Cannot use [] on objects in constant expression
int(4)
string(3) "re3"
string(2) "re"
string(3) "dyn""###,
        0,
    );
}

#[test]
fn constant_expression_callables() {
    check(
        r###"class Foo{ static function __callStatic($n,$a){ return $n; } static function real(){ return 1; } private static function pv(){} } function f($x=Foo::zip(...)){ return $x; } try{ var_dump(f()()); }catch(Error $e){ echo $e->getMessage(),"\n"; } class C{ const X=Foo::pv(...); } try{ C::X; }catch(Error $e){ echo $e->getMessage(),"\n"; } const R=Foo::real(...); echo (R)(); class P{} function g($x=P::no(...)){} try{ g(); }catch(Error $e){ echo $e->getMessage(),"\n"; }"###,
        r###"Creating a callable for the magic __callStatic() method is not supported in constant expressions
Creating a callable for the magic __callStatic() method is not supported in constant expressions
1Call to undefined method P::no()"###,
        0,
    );
}

#[test]
fn constant_expression_spread() {
    check(
        r###"const W=new ArrayObject([1]); try{ class A{ const X=[...W]; } var_dump(A::X); }catch(Error $e){ echo $e->getMessage(),"\n"; } class B{ public $p=[...self::Z]; const Z=5; } try{ new B; }catch(Error $e){ echo $e->getMessage(),"\n"; } function f($x=[...E]){ } const E=5; try{ f(); }catch(Error $e){ echo $e->getMessage(),"\n"; }"###,
        r###"Only arrays can be unpacked in constant expression
Only arrays can be unpacked in constant expression
Only arrays can be unpacked in constant expression"###,
        0,
    );
}

#[test]
fn sort_strings_of_objects() {
    check(
        r###"class S{ function __construct(public $v){} function __toString(){ return $this->v; } } function s($a){ return implode(",",array_map(fn($x)=>(string)$x,$a)).json_encode(array_keys($a))."\n"; } $m=fn()=>[new S("b10"),new S("B2"),"a",new S("b9"),3]; foreach(["sort","rsort","asort","arsort"] as $f) foreach([0,2,5,6,10,14,SORT_STRING|SORT_FLAG_CASE] as $fl){ $a=$m(); if($fl==0) continue; $f($a,$fl); echo $f,$fl,s($a); } $a=$m(); $r=&$a[0]; sort($a,SORT_STRING); echo s($a); $a=$m(); $b=[1,2,3,4,5]; array_multisort($a,SORT_STRING,SORT_DESC,$b); echo s($a),s($b); $fn="sort"; $a=$m(); $fn($a,2); echo s($a); $a=$m(); call_user_func_array("sort",[&$a,2]); echo s($a); try{ $a=[new stdClass,"x"]; sort($a,2); }catch(Error $e){ echo $e->getMessage(),count($a),$e->getTraceAsString(),"\n"; } $a=[[1],"b"]; sort($a,2); var_dump($a); enum EE{case A;} try{ $a=[EE::A,"x"]; asort($a,2);}catch(Error $e){ echo $e->getMessage(),"\n"; } class T{ function __toString(){ throw new Exception("boo"); } } try{ $a=[new T,"x"]; sort($a,2);}catch(Exception $e){ echo $e->getMessage(),count($a),"\n"; } try{ $a=[new T]; array_multisort($a,SORT_STRING);}catch(Exception $e){ echo $e->getMessage(),"\n"; }"###,
        r###"sort23,B2,a,b10,b9[0,1,2,3,4]
sort53,B2,a,b10,b9[0,1,2,3,4]
sort63,B2,a,b9,b10[0,1,2,3,4]
sort103,a,b10,B2,b9[0,1,2,3,4]
sort143,a,B2,b9,b10[0,1,2,3,4]
sort103,a,b10,B2,b9[0,1,2,3,4]
rsort2b9,b10,a,B2,3[0,1,2,3,4]
rsort5b9,b10,a,B2,3[0,1,2,3,4]
rsort6b10,b9,a,B2,3[0,1,2,3,4]
rsort10b9,B2,b10,a,3[0,1,2,3,4]
rsort14b10,b9,B2,a,3[0,1,2,3,4]
rsort10b9,B2,b10,a,3[0,1,2,3,4]
asort23,B2,a,b10,b9[4,1,2,0,3]
asort53,B2,a,b10,b9[4,1,2,0,3]
asort63,B2,a,b9,b10[4,1,2,3,0]
asort103,a,b10,B2,b9[4,2,0,1,3]
asort143,a,B2,b9,b10[4,2,1,3,0]
asort103,a,b10,B2,b9[4,2,0,1,3]
arsort2b9,b10,a,B2,3[3,0,2,1,4]
arsort5b9,b10,a,B2,3[3,0,2,1,4]
arsort6b10,b9,a,B2,3[0,3,2,1,4]
arsort10b9,B2,b10,a,3[3,1,0,2,4]
arsort14b10,b9,B2,a,3[0,3,1,2,4]
arsort10b9,B2,b10,a,3[3,1,0,2,4]
3,B2,a,b10,b9[0,1,2,3,4]
b9,b10,a,B2,3[0,1,2,3,4]
4,1,3,2,5[0,1,2,3,4]
3,B2,a,b10,b9[0,1,2,3,4]
3,B2,a,b10,b9[0,1,2,3,4]
Object of class stdClass could not be converted to string2#0 Command line code(1): sort(Array, 2)
#1 {main}

Warning: Array to string conversion in Command line code on line 1
array(2) {
  [0]=>
  array(1) {
    [0]=>
    int(1)
  }
  [1]=>
  string(1) "b"
}
Object of class EE could not be converted to string
boo2"###,
        0,
    );
}

#[test]
fn array_unique_of_objects() {
    check(
        r###"function t($f){ try{ var_dump($f()); }catch(Error $e){ echo $e->getMessage(),"\n"; } } class S{ function __construct(public $v){} function __toString(){ return $this->v; } } $o=new stdClass; foreach([2] as $f){ echo "-- $f\n"; t(fn()=>array_unique([$o],$f)); t(fn()=>array_unique([[1],$o,"a"],$f)); t(fn()=>count(array_unique([new S("a"),"a","A",new S("b")],$f))); t(fn()=>array_unique([fn()=>1,2],$f)); } t(fn()=>array_unique([])); t(fn()=>array_unique([null,"",false,0,"0"]));"###,
        r###"-- 2
array(1) {
  [0]=>
  object(stdClass)#1 (0) {
  }
}

Warning: Array to string conversion in Command line code on line 1
Object of class stdClass could not be converted to string
int(3)
Object of class Closure could not be converted to string
array(0) {
}
array(2) {
  [0]=>
  NULL
  [3]=>
  int(0)
}"###,
        0,
    );
}

#[test]
fn by_reference_builtin_in_the_trace() {
    check(
        r###"function t($f){ try{ $f(); }catch(Throwable $e){ echo $e->getMessage(),"\n",$e->getTraceAsString(),"\n"; } } class O{ public $p=5; } t(function(){ $a=5; sort($a); }); t(function(){ $o=new O; sort($o->p); }); t(function(){ $a=5; array_push($a,...[1,2]); }); t(function(){ $a=[new stdClass,1]; rsort($a,...[2]); }); t(function(){ $o=new O; $o->p=[new stdClass,1]; asort($o->p,2); });"###,
        r###"sort(): Argument #1 ($array) must be of type array, int given
#0 Command line code(1): sort(5)
#1 Command line code(1): {closure:Command line code:1}()
#2 Command line code(1): t(Object(Closure))
#3 {main}
sort(): Argument #1 ($array) must be of type array, int given
#0 Command line code(1): sort(5)
#1 Command line code(1): {closure:Command line code:1}()
#2 Command line code(1): t(Object(Closure))
#3 {main}
array_push(): Argument #1 ($array) must be of type array, int given
#0 Command line code(1): array_push(5, 1, 2)
#1 Command line code(1): {closure:Command line code:1}()
#2 Command line code(1): t(Object(Closure))
#3 {main}
Object of class stdClass could not be converted to string
#0 Command line code(1): rsort(Array, 2)
#1 Command line code(1): {closure:Command line code:1}()
#2 Command line code(1): t(Object(Closure))
#3 {main}
Object of class stdClass could not be converted to string
#0 Command line code(1): asort(Array, 2)
#1 Command line code(1): {closure:Command line code:1}()
#2 Command line code(1): t(Object(Closure))
#3 {main}"###,
        0,
    );
}

#[test]
fn shutdown_registered_at_shutdown() {
    check(
        r###"register_shutdown_function(function(){ echo "1\n"; register_shutdown_function(function(){ echo "3\n"; register_shutdown_function(fn()=>print("4\n")); }); }); register_shutdown_function(function(){ echo "2\n"; register_shutdown_function(fn()=>print("5\n")); });"###,
        r###"1
2
3
5
4"###,
        0,
    );
}

#[test]
fn shutdown_scope() {
    check(
        r###"class A{ private function p($x){ echo __METHOD__,$x,isset($this)?"T":"-","\n"; } protected static function q(){ echo static::class,"\n"; } function r(){ register_shutdown_function([$this,"p"],1); register_shutdown_function("self::q"); register_shutdown_function(["static","q"]); register_shutdown_function(fn()=>$this->p(3)); register_shutdown_function(function(){ register_shutdown_function([new A,"pub"]); echo isset($this)?"T":"-","\n"; }); } function pub(){ echo "pub\n"; } } class B extends A{} (new B)->r(); function ff(...$a){ echo json_encode($a),"\n";  } register_shutdown_function("ff",1,2);"###,
        r###"Deprecated: Use of "self" in callables is deprecated in Command line code on line 1

Deprecated: Use of "static" in callables is deprecated in Command line code on line 1
A::p1T
B
B
A::p3T
T
[1,2]
pub"###,
        0,
    );
}

#[test]
fn constant_namespace_folds_case() {
    check(
        r###"define("NS1\\Ns2\\Co","v"); echo constant("ns1\\nS2\\Co"),"\n"; var_dump(defined("NS1\\NS2\\Co"),defined("NS1\\NS2\\co")); echo \ns1\ns2\Co,"\n"; var_dump(define("ns1\\ns2\\Co",2)); try{ echo \ns1\ns2\co; }catch(Error $e){ echo $e->getMessage(),"\n"; }"###,
        r###"v
bool(true)
bool(false)
v

Warning: Constant ns1\ns2\Co already defined, this will be an error in PHP 9 in Command line code on line 1
bool(false)
Undefined constant "ns1\ns2\co""###,
        0,
    );
}

#[test]
fn static_initialised_by_its_own_call() {
    check(
        r###"function foo($i){ static $a = $i <= 2 ? foo($i+1) : "Done $i"; return $a; } var_dump(foo(0),foo(9)); class D{ function __construct(public $n){} function __destruct(){ echo "d{$this->n} "; } } function h($i){ static $o = $i<2 ? [h($i+1),new D("o$i")][1] : new D("i$i"); return $o; } var_dump(h(0)->n); function gen(){ static $q = yield 1; var_dump($q); } $x=gen(); $y=gen(); $x->current(); $y->current(); $x->send("x"); $y->send("y");"###,
        r###"string(6) "Done 3"
string(6) "Done 3"
do1 do0 string(2) "i2"
string(1) "x"
string(1) "x"
di2"###,
        0,
    );
}

#[test]
fn constant_refused_gives_no_attributes() {
    check(
        r###"#[Attribute] class MA{} const CC=1; #[MA] const CC=2; var_dump(count((new ReflectionConstant("CC"))->getAttributes())); #[MA] const DD=1; const DD=2; var_dump(count((new ReflectionConstant("DD"))->getAttributes()));"###,
        r###"Warning: Constant CC already defined, this will be an error in PHP 9 in Command line code on line 1
int(0)

Warning: Constant DD already defined, this will be an error in PHP 9 in Command line code on line 1
int(1)"###,
        0,
    );
}

#[test]
fn increments_of_this() {
    check(
        r###"class F{ function t($f){ try{ var_dump($f()); }catch(Throwable $e){ echo get_class($e),$e->getMessage(),"\n"; } } function r(){ $this->t(function(){ return ++$this; }); $this->t(function(){ return $this++; }); $this->t(function(){ --$this; }); $this->t(function(){ $this--; }); } } (new F)->r(); function z(){ try{ ++$this; }catch(Throwable $e){ echo $e->getMessage(),"\n"; } } z();"###,
        r###"TypeErrorCannot increment F
TypeErrorCannot increment F
TypeErrorCannot decrement F
TypeErrorCannot decrement F
Using $this when not in object context"###,
        0,
    );
}

#[test]
fn append_as_an_argument() {
    check(
        r###"class X{ function r(&$t){ $t="ok"; } function v($t){} static function s($t){} function run(){ $a=[]; $this->r($a[]); try{ $this->v($a[]); }catch(Error $e){ echo $e->getMessage(),"\n"; } var_dump($a); } } (new X)->run();"###,
        r###"Cannot use [] for reading
array(1) {
  [0]=>
  string(2) "ok"
}"###,
        0,
    );
}

#[test]
fn parent_hook_of_a_private_property() {
    check(
        r###"class A { private int $prop=1; private $h { get => 5; } protected $q=3; } class B extends A { public int $prop { get => parent::$prop::get(); } public $h { get => parent::$h::get(); } public $q { get => parent::$q::get(); set { parent::$q::set($value); } } } function t($f){ try{ var_dump($f()); }catch(Error $e){ echo get_class($e),$e->getMessage(),"\n"; } } $b=new B; t(fn()=>$b->prop); t(fn()=>$b->h); t(fn()=>$b->q); t(fn()=>$b->q=8);"###,
        r###"ErrorCannot access private property A::$prop
ErrorCannot access private property A::$h
NULL
int(8)"###,
        0,
    );
}

#[test]
fn reflection_method_constructor() {
    check(
        r###"class T{ function f(){} } foreach([true,1.5,null,[],new stdClass,"f","nope",""] as $m){ try{ $r=new ReflectionMethod("T",$m); echo $r->name,"\n"; }catch(Throwable $e){ echo get_class($e),": ",$e->getMessage(),"\n"; } } try{ new ReflectionMethod("T","f",1); }catch(Throwable $e){ echo get_class($e),": ",$e->getMessage(),"\n"; } class H{ public $p{ get=>1; } } echo (new ReflectionProperty("H","p"))->getHook(PropertyHookType::Get)->name,"\n"; echo (new ReflectionMethod("T::f"))->class,"\n"; var_dump((new ReflectionClass("Closure"))->getMethod("__invoke")->name);"###,
        r###"ReflectionException: Method T::1() does not exist
ReflectionException: Method T::1.5() does not exist
ReflectionException: ReflectionMethod::__construct(): Argument #1 ($objectOrMethod) must be a valid method name
TypeError: ReflectionMethod::__construct(): Argument #2 ($method) must be of type ?string, array given
TypeError: ReflectionMethod::__construct(): Argument #2 ($method) must be of type ?string, stdClass given
f
ReflectionException: Method T::nope() does not exist
ReflectionException: Method T::() does not exist
ArgumentCountError: ReflectionMethod::__construct() expects at most 2 arguments, 3 given
$p::get

Deprecated: Calling ReflectionMethod::__construct() with 1 argument is deprecated, use ReflectionMethod::createFromMethodName() instead in Command line code on line 1
T
string(8) "__invoke""###,
        0,
    );
}

#[test]
fn reflection_zend_extension() {
    check(
        r###"$e=new ReflectionZendExtension("Zend OPcache"); var_dump($e->getName(),$e->name,$e->getVersion(),$e->getAuthor(),$e->getURL(),$e->getCopyright(),(string)$e); foreach(["zend opcache","nope",""] as $n){ try{ $x=new ReflectionZendExtension($n); var_dump($x->name); }catch(Throwable $t){ echo get_class($t),$t->getMessage(),"\n"; } } foreach([1,null,[]] as $n){ try{ new ReflectionZendExtension($n); }catch(Throwable $t){ echo get_class($t),$t->getMessage(),"\n"; } }"###,
        r###"string(12) "Zend OPcache"
string(12) "Zend OPcache"
string(5) "8.5.7"
string(17) "Zend Technologies"
string(20) "http://www.zend.com/"
string(13) "Copyright (c)"
string(96) "Zend Extension [ Zend OPcache 8.5.7 Copyright (c) by Zend Technologies <http://www.zend.com/> ]
"
ReflectionExceptionZend Extension "zend opcache" does not exist
ReflectionExceptionZend Extension "nope" does not exist
ReflectionExceptionZend Extension "" does not exist
ReflectionExceptionZend Extension "1" does not exist

Deprecated: ReflectionZendExtension::__construct(): Passing null to parameter #1 ($name) of type string is deprecated in Command line code on line 1
ReflectionExceptionZend Extension "" does not exist
TypeErrorReflectionZendExtension::__construct(): Argument #1 ($name) must be of type string, array given"###,
        0,
    );
}

#[test]
fn reflection_parameter_class_of_a_union() {
    check(
        r###"interface I{} class K implements I{ function a(I|K $a, null|string|K $b, int|string $c, ?I $d, self|int $e, Nope|K $f, I&K $g){} } function p($i){ try{ $c=@(new ReflectionParameter(["K","a"],$i))->getClass(); var_dump($c?->name); }catch(Throwable $e){ echo get_class($e),$e->getMessage(),"\n"; } } for($i=0;$i<7;$i++)p($i); var_dump(@(new ReflectionParameter("iterator_to_array",0))->getClass()->name);"###,
        r###"NULL
string(1) "K"
NULL
string(1) "I"
string(1) "K"
NULL
NULL
string(11) "Traversable""###,
        0,
    );
}

#[test]
fn regex_encoding_names() {
    check(
        r###"foreach(["utf8","EUC-JP","SJIS","UTF-16be","us-ascii","iso-8859-11","","nope"] as $n){ try{ var_dump(mb_regex_encoding($n),mb_regex_encoding()); }catch(ValueError $e){ echo $e->getMessage(),"\n"; } }"###,
        r###"bool(true)
string(5) "UTF-8"
bool(true)
string(6) "EUC-JP"
bool(true)
string(4) "SJIS"
bool(true)
string(6) "UTF-16"
bool(true)
string(5) "ASCII"
mb_regex_encoding(): Argument #1 ($encoding) must be a valid encoding, "iso-8859-11" given
mb_regex_encoding(): Argument #1 ($encoding) must be a valid encoding, "" given
mb_regex_encoding(): Argument #1 ($encoding) must be a valid encoding, "nope" given"###,
        0,
    );
}

#[test]
fn secure_engine_not_cloneable() {
    check(
        r###"try{ $x=clone new Random\Engine\Secure; }catch(Error $e){ echo $e->getMessage(),"\n"; } try{ $x=clone(new Random\Engine\Secure,["a"=>1]); }catch(Error $e){ echo $e->getMessage(),"\n"; }"###,
        r###"Trying to clone an uncloneable object of class Random\Engine\Secure
Trying to clone an uncloneable object of class Random\Engine\Secure"###,
        0,
    );
}

#[test]
fn coalesce_on_plain_properties() {
    check(
        r###"class G{ public $a=1; public ?int $t; private $pr=5; public $n=null; public readonly int $ro; public $h{ get=>$this->h2; } public $h2=7; public private(set) int $pv=3; function in(){ return [$this->pr??"d",$this->t??"u",$this->ro??"ro"]; } } class Mg{ private $z=1; public $u; function __isset($n){ echo "I$n "; return true; } function __get($n){ echo "G$n "; return null; } } $g=new G; var_dump($g->a??9,$g->t??9,$g->pr??9,$g->n??9,$g->ro??9,$g->h??9,$g->pv??9,$g->zz??9,$g->in()); $g->dyn=4; var_dump($g->dyn??0); $g->n??=6; $g->t??=8; var_dump($g->n,$g->t); $m=new Mg; unset($m->u); var_dump($m->z??"dz",$m->u??"du",$m->q??"dq"); $r=&$g->a; $r=null; var_dump($g->a??"nul"); $g->a??=[]; $g->a["k"]??=1; $g->a["k"]??=2; var_dump($g->a); $x=null; var_dump($x->a??1,$x?->a??2); class Ch extends G{ private $pr=50; } var_dump((new Ch)->pr??"hid"); $f=Closure::bind(fn($o)=>$o->pr??"no",null,G::class); var_dump($f($g),$f(new Ch)); $lz=(new ReflectionClass("G"))->newLazyGhost(function($o){ echo "init "; $o->a=77; }); var_dump($lz->a??0); $s=new SplObjectStorage; var_dump($s->nope??"np");"###,
        r###"int(1)
int(9)
int(9)
int(9)
int(9)
int(7)
int(3)
int(9)
array(3) {
  [0]=>
  int(5)
  [1]=>
  string(1) "u"
  [2]=>
  string(2) "ro"
}

Deprecated: Creation of dynamic property G::$dyn is deprecated in Command line code on line 1
int(4)
int(6)
int(8)
Iz Gz Iu Gu Iq Gq string(2) "dz"
string(2) "du"
string(2) "dq"
string(3) "nul"
array(1) {
  ["k"]=>
  int(1)
}
int(1)
int(2)
string(3) "hid"
int(5)
int(5)
init int(77)
string(2) "np""###,
        0,
    );
}

#[test]
fn enum_table_outside_constant_expressions() {
    check(
        r###"enum E:int { case A=1; case B=X1; } const X1=1; class K { const C=E::A; public $p=E::A; static $s=E::B; } const GC=E::B; var_dump(K::C,(new K)->p,K::$s,GC); function f(E $e=E::B){ return $e->name; } var_dump(f()); try{ E::A; }catch(Error $e){ echo $e->getMessage(),"\n"; } function g($x=1){ return E::A; } try{ g(); }catch(Error $e){ echo $e->getMessage(),"\n"; }"###,
        r###"enum(E::A)
enum(E::A)
enum(E::B)
enum(E::B)
string(1) "B"
Duplicate value in enum E for cases A and B
Duplicate value in enum E for cases A and B"###,
        0,
    );
}

#[test]
fn lone_objects_are_not_converted() {
    check(
        r###"class X{} class B{ function __toString(){ throw new Exception("boom"); } } $a=[1,2]; $b=[new X,"a"]; var_dump(array_multisort($a,$b,SORT_STRING)); foreach([new X,new B] as $o){ $c=[$o]; var_dump(sort($c,SORT_STRING),natsort($c),arsort($c,SORT_STRING|SORT_FLAG_CASE),array_multisort($c,SORT_STRING),count(array_unique($c))); } $a=[1,1,2]; $b=["x",new B,"y"]; try{ array_multisort($a,$b,SORT_STRING); }catch(Exception $e){ echo $e->getMessage(),"\n"; } $a=[1,1,2]; $b=["x","w",new B]; var_dump(array_multisort($a,$b,SORT_STRING),$b[0]); var_dump(array_unique(["a","A","b"],SORT_STRING|SORT_FLAG_CASE));"###,
        r###"bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
int(1)
bool(true)
bool(true)
bool(true)
bool(true)
int(1)
boom
bool(true)
string(1) "w"
array(2) {
  [0]=>
  string(1) "a"
  [2]=>
  string(1) "b"
}"###,
        0,
    );
}

#[test]
fn namespaced_constant_before_the_global_one() {
    check(
        r###"namespace FOO { const BAR="ns"; const E_ALL="nsE"; } namespace { const BAR="global"; } namespace foo { var_dump(BAR,E_ALL,\BAR,\E_ALL); } namespace Foo\Baz { const Q=1; const Q=2; var_dump(BAR); } namespace { define("FOO\\Baz\\Q",3); }"###,
        r###"string(2) "ns"
string(3) "nsE"
string(6) "global"
int(30719)

Warning: Constant foo\baz\Q already defined, this will be an error in PHP 9 in Command line code on line 1
string(6) "global"

Warning: Constant foo\baz\Q already defined, this will be an error in PHP 9 in Command line code on line 1"###,
        0,
    );
}

#[test]
fn random_objects_not_cloneable() {
    check(
        r###"foreach([new Random\Randomizer, new Random\Engine\Secure] as $o){ try{ clone $o; }catch(Error $e){ echo $e->getMessage(),"\n"; } try{ clone($o,["q"=>1]); }catch(Error $e){ echo $e->getMessage(),"\n"; } var_dump(method_exists($o,"__clone")); } var_dump((clone new Random\Engine\Mt19937(3))->generate()===(new Random\Engine\Mt19937(3))->generate());"###,
        r###"Trying to clone an uncloneable object of class Random\Randomizer
Trying to clone an uncloneable object of class Random\Randomizer
bool(false)
Trying to clone an uncloneable object of class Random\Engine\Secure
Trying to clone an uncloneable object of class Random\Engine\Secure
bool(false)
bool(true)"###,
        0,
    );
}
