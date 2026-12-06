<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function tr($f){try{$r=$f();return $r instanceof Traversable?d(iterator_to_array($r,false)):d($r);}catch(Throwable $e){return get_class($e).":".$e->getMessage()."@".$e->getLine()."/".basename($e->getFile())."#".count($e->getTrace())."[".implode(",",array_map(fn($f)=>($f['class']??'').($f['type']??'').$f['function'].'('.count($f['args']??[]).')',$e->getTrace()))."]";}}

set_error_handler(function($n,$s,$f,$l){echo "[E$n:$s@$l]";return true;});
#[\Deprecated] function d0(){return 0;}
#[\Deprecated("msg",since:"1.2")] function d1($a,$b=2){return [$a,$b];}
#[\Deprecated(since:"9")] function d2(int ...$r){return $r;}
#[\Deprecated(message:"g")] function dg($a){yield $a;}
#[Attribute] class Marker{function __construct(public $x=1){echo "[mk]";}}
#[Marker(5)] function plain($a,$b=2){return [$a,$b];}
#[Marker, \Deprecated("two")] function both($a){return $a;}
#[\Deprecated("ref")] function &dr(array &$a){return $a;}
#[\Deprecated("rec")] function drec($n){return $n>0?drec($n-1)+1:0;}
class DC{ #[\Deprecated("ctor")] function __construct(public $v=1){}
 #[\Deprecated("m")] function m($a=1){return $a;} #[\Deprecated("s")] static function s($a=1){return $a;}
 #[\Deprecated("inv")] function __invoke($a=1){return $a;} #[\Deprecated("ts")] function __toString(){return "ts";}
 #[\Deprecated("get")] function __get($n){return $n;} #[\Deprecated("d")] function __destruct(){}
 #[\Deprecated("pm")] private function pm(){return 'pm';} function callPm(){return $this->pm();} }
trait DT{ #[\Deprecated("tm")] function tm(){return 'tm';} } class DU{use DT;} class DV extends DU{function tm(){return parent::tm().'!';}}
interface DI{ #[\Deprecated("im")] function im(); } class DJ implements DI{function im(){return 'im';}}
abstract class DA{ #[\Deprecated("am")] abstract function am(); } class DB extends DA{function am(){return 'am';}}
enum DE{case A; #[\Deprecated("em")] function em(){return $this->name;} #[\Deprecated("es")] static function es(){return 1;}}
$dcl=#[\Deprecated("cl")] function($a=1){return $a;};
t(function(){return tr(fn()=>d0());});
t(function(){return tr(fn()=>d1(1));});
t(function(){return tr(fn()=>d1(b:1,a:2));});
t(function(){return tr(fn()=>d1(b:1));});
t(function(){return tr(fn()=>d1());});
t(function(){return tr(fn()=>d2(1,2));});
t(function(){return tr(fn()=>d2("x"));});
t(function(){return tr(fn()=>d2(...['a'=>1]));});
t(function(){return tr(fn()=>dg(1));});
t(function(){return tr(function(){$g=dg(1);echo "[made]";return $g->current();});});
t(function(){return tr(fn()=>dg());});
t(function(){return tr(fn()=>plain(1));});
t(function(){return tr(fn()=>plain(b:1));});
t(function(){return tr(fn()=>plain(...['b'=>1,'a'=>3]));});
t(function(){return tr(fn()=>both(1));});
t(function(){return tr(function(){$a=[1];$r=&dr($a);$r[]=2;return $a;});});
t(function(){return tr(fn()=>drec(2));});
t(function(){return tr(fn()=>(new DC)->v);});
t(function(){return tr(fn()=>(new DC(v:3))->m(a:2));});
t(function(){return tr(fn()=>DC::s());});
t(function(){return tr(function(){$o=@new DC;return $o(4);});});
t(function(){return tr(function(){$o=@new DC;return (string)$o;});});
t(function(){return tr(function(){$o=@new DC;return $o->zz;});});
t(function(){return tr(function(){$o=@new DC;return $o->callPm();});});
t(function(){return tr(fn()=>(new DU)->tm());});
t(function(){return tr(fn()=>(new DV)->tm());});
t(function(){return tr(fn()=>(new DJ)->im());});
t(function(){return tr(fn()=>(new DB)->am());});
t(function(){return tr(fn()=>DE::A->em());});
t(function(){return tr(fn()=>DE::es());});
t(function(){global $dcl;return tr(fn()=>$dcl(2));});
t(function(){global $dcl;return tr(fn()=>call_user_func_array($dcl,['a'=>3]));});
t(function(){global $dcl;return tr(fn()=>array_map($dcl,[1,2]));});
t(function(){return tr(fn()=>array_map('d0',[]));});
t(function(){return tr(fn()=>call_user_func('d0'));});
t(function(){return tr(fn()=>call_user_func_array('d1',['b'=>1,'a'=>2]));});
t(function(){return tr(fn()=>call_user_func_array([new DU,'tm'],[]));});
t(function(){return tr(fn()=>call_user_func('DC::s',5));});
t(function(){return tr(function(){$f=d1(...);return $f(1);});});
t(function(){return tr(function(){$f='d1';return $f(...['a'=>1]);});});
t(function(){return tr(fn()=>usort($GLOBALS['zz'],'d1'));});
t(function(){return tr(function(){$a=[3,1,2];usort($a,#[\Deprecated("cmp")] fn($x,$y)=>$x<=>$y);return $a;});});
t(function(){return tr(fn()=>@d0());});
t(function(){return tr(fn()=>(new ReflectionFunction('d1'))->invoke(1));});
t(function(){return tr(fn()=>(new ReflectionFunction('d1'))->isDeprecated());});
t(function(){return tr(fn()=>count((new ReflectionFunction('both'))->getAttributes()));});
t(function(){return tr(fn()=>(new ReflectionFunction('plain'))->getAttributes()[0]->newInstance()->x);});
t(function(){set_error_handler(function($n,$s){throw new Exception("thrown:$s");});try{return tr(fn()=>d1(1));}finally{restore_error_handler();}});
t(function(){set_error_handler(function($n,$s){throw new Exception("thrown:$s");});try{return tr(fn()=>d1(b:1));}finally{restore_error_handler();}});
t(function(){set_error_handler(function($n,$s){static $k=0;if($k++<1){echo "[re]";d0();}return true;});try{return tr(fn()=>d0());}finally{restore_error_handler();}});
