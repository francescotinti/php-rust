<?php
class AO implements ArrayAccess{ function offsetGet($o):mixed{return 1;} function offsetSet($o,$v):void{} function offsetExists($o):bool{return true;} function offsetUnset($o):void{} }
function t($f){ try{ var_dump($f()); }catch(Throwable $e){ echo get_class($e),": ",$e->getMessage(),"\n"; } }
const ARR=["a"=>["b"=>[1,2]],"s"=>"xyz"]; class C{ const X=ARR["a"]["b"][1]; const Y=ARR["s"][0]; const Z=ARR["no"]??7; const W=ARR["a"]["zz"]["q"]??8; const SP=[...ARR["a"]["b"],...[3]]; public $p=ARR["a"]["b"]; public $q=[...self::SP,9]; static $st=ARR["s"][2]; }
t(fn()=>[C::X,C::Y,C::Z,C::W,C::SP,(new C)->p,(new C)->q,C::$st]);
const OB=new AO; class K{ const A=OB["x"]??1; const B=[...OB]; const F=OB["x"]["y"]; static $s=OB["x"]; } t(fn()=>K::A); t(fn()=>K::B); t(fn()=>K::F); t(fn()=>K::$s);
#[Attribute] class At{ function __construct(public $v){} } #[At(OB["x"])] class AU{} t(fn()=>(new ReflectionClass("AU"))->getAttributes()[0]->newInstance()); t(fn()=>(new ReflectionClass("AU"))->getAttributes()[0]->getArguments());
function d($a=ARR["a"],$b=[1][0]){ return $a["b"][0].$b; } t(fn()=>d());  function st(){ static $a=OB["x"]; static $b=[...new ArrayIterator([1])]; return [$a,$b]; } t(fn()=>st()); $cl=fn($z=OB["q"])=>$z; t(fn()=>$cl()); t(fn()=>$cl(4));
class Foo{ static function __callStatic($n,$a){return $n;} static function re(){return "re";} function g($x=self::re(...),$y=strlen(...)){ return $x().$y("abc"); } } t(fn()=>(new Foo)->g()); const CL=Foo::re(...); t(fn()=>(CL)()); t(fn()=>(Foo::dyn(...))());
