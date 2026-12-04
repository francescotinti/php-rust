<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}
function f($a,$b=2,$c=3){return "f:$a:$b:$c";}
function ft(int $a,float|string $b=2.5,?C $c=null){return "ft:".json_encode([$a,$b,$c===null]);}
function dflt($a,$b=[1,2],$c=PHP_INT_SIZE,$d=M_X){return json_encode([$a,$b,$c,$d]);} const M_X='mx';
function dprev($a,$b=null){$b??=$a*2;return "$a:$b";}
function argsf($a=1,$b=2,$c=3){return json_encode([func_num_args(),func_get_args()]);}
abstract class A{ abstract function ab($a); static function make(){return new static;} protected function pr($a,$b=2){return "pr:$a:$b";} private function pv($a){return "A.pv:$a";} function callPv(){return call_user_func_array([$this,'pv'],['a'=>1]);} function callPr(){return call_user_func_array([$this,'pr'],['b'=>5,'a'=>1]);} function cl(){return function($a,$b=2){return get_class($this).":$a:$b";};} static function scl(){return static function($a,$b=2){return static::class.":$a:$b";};}}
class C extends A{ function ab($a){return "ab:$a";} private function pv($a){return "C.pv:$a";} function m($a,$b=2){return "m:$a:$b";} static function s($a,$b=2){return static::class.".s:$a:$b";} function __invoke($a,$b=2){return "i:$a:$b";} function inner(){return call_user_func_array('self::s',['b'=>1,'a'=>0]);} function inner2(){return call_user_func_array([$this,'pv'],['a'=>2]);} function inner3(){return call_user_func_array('static::s',['a'=>0]);}}
class D extends C{}
class MC{ function __call($n,$x){return $n.json_encode($x);} static function __callStatic($n,$x){return "S".$n.json_encode($x);} }
enum E:int{case X=1; static function of($v,$w=0){return self::from($v)->name.$w;} function lab($pre,$post=''){return $pre.$this->name.$post;} const K=self::X;}
interface I{static function mk($a,$b=1);} class IM implements I{static function mk($a,$b=1){return "mk:$a:$b";}}
trait T{function tm($a,$b=1){return "tm:$a:$b:".self::class;} static function ts($a,$b=1){return "ts:$a:$b:".static::class;}} class UT{use T;}
t(fn()=>call_user_func_array('f',['a'=>1,'b'=>2,'c'=>3]));
t(fn()=>call_user_func_array('f',['a'=>1,'c'=>3]));
t(fn()=>call_user_func_array('f',['c'=>3,'a'=>1]));
t(fn()=>call_user_func_array('F',['a'=>1]));
t(fn()=>call_user_func_array('\\f',['a'=>1,'b'=>5]));
t(fn()=>call_user_func_array('ft',['a'=>1,'b'=>2]));
t(fn()=>call_user_func_array('ft',['a'=>1,'c'=>new C]));
t(fn()=>call_user_func_array('ft',['a'=>'1']));
t(fn()=>call_user_func_array('ft',['b'=>'x','a'=>1.0]));
t(fn()=>call_user_func_array('dflt',['a'=>1]));
t(fn()=>call_user_func_array('dflt',['a'=>1,'d'=>4]));
t(fn()=>call_user_func_array('dprev',['a'=>4]));
t(fn()=>call_user_func_array('argsf',['a'=>7]));
t(fn()=>call_user_func_array('argsf',['a'=>7,'b'=>8]));
t(fn()=>call_user_func_array('argsf',[7,'b'=>8]));
t(fn()=>call_user_func_array('argsf',[7,8,'c'=>9]));
t(fn()=>call_user_func_array([new C,'m'],['a'=>1,'b'=>5]));
t(fn()=>call_user_func_array([new D,'m'],['b'=>5,'a'=>1]));
t(fn()=>call_user_func_array([new C,'ab'],['a'=>1]));
t(fn()=>call_user_func_array(['D','s'],['a'=>1]));
t(fn()=>call_user_func_array('D::s',['b'=>3,'a'=>1]));
t(fn()=>call_user_func_array([new D,'s'],['a'=>1]));
t(fn()=>call_user_func_array(new D,['b'=>3,'a'=>1]));
t(fn()=>call_user_func_array([new D,'__invoke'],['a'=>1]));
t(fn()=>(new C)->inner());
t(fn()=>(new D)->inner());
t(fn()=>(new C)->inner2());
t(fn()=>(new D)->inner3());
t(fn()=>(new D)->callPv());
t(fn()=>(new D)->callPr());
t(fn()=>call_user_func_array([new C,'pr'],['a'=>1]));
t(fn()=>call_user_func_array((new D)->cl(),['b'=>3,'a'=>1]));
t(fn()=>call_user_func_array(D::scl(),['b'=>3,'a'=>1]));
t(fn()=>call_user_func_array([(new D)->cl(),'__invoke'],['a'=>1]));
t(fn()=>call_user_func_array(Closure::bind(function($a){return $this->pv($a);},new C,C::class),['a'=>9]));
t(fn()=>call_user_func_array([new MC,'foo'],['a'=>1,'b'=>2]));
t(fn()=>call_user_func_array([new MC,'foo'],[1,'b'=>2]));
t(fn()=>call_user_func_array('MC::bar',['a'=>1]));
t(fn()=>call_user_func_array(['MC','bar'],[1,2,'z'=>3]));
t(fn()=>call_user_func_array('E::of',['v'=>1,'w'=>2]));
t(fn()=>call_user_func_array([E::X,'lab'],['post'=>']','pre'=>'[']));
t(fn()=>call_user_func_array(E::of(...),['w'=>5,'v'=>1]));
t(fn()=>call_user_func_array(E::X->lab(...),['pre'=>'<']));
t(fn()=>call_user_func_array('IM::mk',['a'=>1]));
t(fn()=>call_user_func_array([new UT,'tm'],['b'=>2,'a'=>1]));
t(fn()=>call_user_func_array('UT::ts',['b'=>2,'a'=>1]));
t(fn()=>call_user_func_array([A::make(...),'__invoke'],[]));
t(fn()=>call_user_func_array(Closure::fromCallable([new MC,'dyn']),['a'=>1,'b'=>2]));
t(fn()=>call_user_func_array(Closure::fromCallable('MC::dyn'),['a'=>1]));
t(fn()=>call_user_func_array((new D)->m(...),['b'=>3,'a'=>1]));
