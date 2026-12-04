<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/,? called in.*| in \/.*/','',$e->getMessage()),"\n";}}
set_error_handler(function($no,$s){echo "[E$no ",preg_replace('/,? called in.*| in \/.*/','',$s),"]";return true;});
#[\Deprecated("boom")] function x0($a=1){echo "(body)";return "x0:$a";}
#[\Deprecated] function x1(){try{return "try";}finally{echo "(fin)";}}
#[\Deprecated] function xg(){echo "(gbody)";yield 1;yield 2;}
class Z{ public $made=false; #[\Deprecated] function __construct(){echo "(ctor)";$this->made=true;} #[\Deprecated] function __destruct(){echo "(dtor)";} #[\Deprecated] function m(int $i){return $i;} #[\Deprecated] static function s(){return "s";}}
class Y{ #[\Deprecated] function __clone(){echo "(clone)";} #[\Deprecated] function __set($n,$v){echo "(set $n)";} #[\Deprecated] function __isset($n){return true;} #[\Deprecated] function __unset($n){echo "(unset)";} #[\Deprecated] function __serialize():array{return ['k'=>1];} #[\Deprecated] function __unserialize(array $d):void{echo "(unser)";} #[\Deprecated] static function __set_state($a){return new Y;} #[\Deprecated] function __debugInfo(){return ['d'=>1];}}
class It implements IteratorAggregate,Countable,ArrayAccess,JsonSerializable{ #[\Deprecated] function getIterator():Iterator{return new ArrayIterator([1,2]);} #[\Deprecated] function count():int{return 2;} #[\Deprecated] function offsetGet($o):mixed{return "og:$o";} #[\Deprecated] function offsetSet($o,$v):void{echo "(os)";} #[\Deprecated] function offsetExists($o):bool{return true;} #[\Deprecated] function offsetUnset($o):void{echo "(ou)";} #[\Deprecated] function jsonSerialize():mixed{return "js";}}
function thr($f){set_error_handler(function($n,$s){throw new ErrorException("H:$s",0,$n);});try{return $f();}finally{restore_error_handler();}}
function cnt($f){$c=0;set_error_handler(function($n,$s)use(&$c){$c++;return true;});try{$r=$f();}finally{restore_error_handler();}return [$c,$r];}
function fls($f){set_error_handler(function($n,$s){echo "(false)";return false;});try{return $f();}finally{restore_error_handler();}}
t(fn()=>thr(fn()=>x0()));
t(fn()=>thr(fn()=>x1()));
t(fn()=>thr(function(){$g=xg();echo "(made)";foreach($g as $v)echo $v;return 1;}));
t(fn()=>thr(function(){$z=new Z;return $z->made;}));
t(fn()=>thr(fn()=>Z::s()));
t(fn()=>cnt(fn()=>x0()));
t(fn()=>cnt(fn()=>[x0(),x0(2),x0(3)]));
t(fn()=>cnt(function(){$r=[];for($i=0;$i<3;$i++)$r[]=x0($i);return $r;}));
t(fn()=>cnt(function(){$g=xg();$r=[];foreach($g as $v)$r[]=$v;return $r;}));
t(fn()=>cnt(function(){$g=xg();return $g->current();}));
t(fn()=>cnt(function(){$z=new Z;$r=$z->m(4);unset($z);return $r;}));
t(fn()=>cnt(function(){$y=new Y;$c=clone $y;return 1;}));
t(fn()=>cnt(function(){$y=new Y;$y->q=1;return isset($y->q);}));
t(fn()=>cnt(function(){$y=new Y;unset($y->q);return 1;}));
t(fn()=>cnt(function(){$y=new Y;return serialize($y);}));
t(fn()=>cnt(function(){return get_class(unserialize('O:1:"Y":1:{s:1:"k";i:1;}'));}));
t(fn()=>cnt(function(){$i=new It;$r=[];foreach($i as $v)$r[]=$v;return $r;}));
t(fn()=>cnt(function(){$i=new It;return count($i);}));
t(fn()=>cnt(function(){$i=new It;return $i['a'];}));
t(fn()=>cnt(function(){$i=new It;$i['a']=1;return isset($i['b']);}));
t(fn()=>cnt(function(){$i=new It;unset($i['a']);return json_encode($i);}));
t(fn()=>cnt(fn()=>array_map('x0',[1,2])));
t(fn()=>cnt(function(){$a=[3,1,2];usort($a,#[\Deprecated] fn($p,$q)=>$p<=>$q);return $a;}));
t(fn()=>cnt(fn()=>(new Z)->m("5")));
t(fn()=>fls(fn()=>x0()));
t(fn()=>cnt(fn()=>@x0()));
t(function(){$r=x0();$e=error_get_last();return [$r,$e===null?null:$e['message']];});
t(function(){set_error_handler(null);ini_set('display_errors','0');$r=@x0();$e=error_get_last();restore_error_handler();return [$r,$e===null?null:[$e['type'],$e['message'],$e['line']]];});
t(fn()=>thr(fn()=>(new Z)->m("5")));
t(fn()=>cnt(function(){ $f=x0(...); return $f(); }));
t(fn()=>cnt(function(){ $r=new ReflectionFunction('x0'); return $r->invoke(5); }));
t(fn()=>cnt(function(){ return var_export(new Y,true)!=='' ; }));
