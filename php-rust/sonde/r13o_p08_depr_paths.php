<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e)," L",$e->getLine()," T",count($e->getTrace())," ",implode(">",array_map(fn($x)=>($x['class']??'').($x['type']??'').$x['function'].'@'.($x['line']??'-'),$e->getTrace())),"\n";}}
set_error_handler(function($n,$s,$f,$l){echo "[h$n:$s@$l]";return true;});

#[\Deprecated("fm")] function df($a=1){return $a;}
#[\Deprecated] function &dr(){static $x=1;return $x;}
#[\Deprecated] function drec($n){return $n?drec($n-1)+1:0;}
#[\Deprecated("g")] function dgen(){yield 1;yield 2;}
class D{#[\Deprecated("m")] function m($a=1){return $a;} #[\Deprecated("s")] static function s($a=1){return $a;}
 #[\Deprecated("c")] function __construct(){} #[\Deprecated("i")] function __invoke($a=1){return $a;} #[\Deprecated("ts")] function __toString(){return "str";}
 #[\Deprecated("get")] function __get($n){return 5;} #[\Deprecated("d")] function __destruct(){}
 #[\Deprecated("cnt")] function count(){return 3;}}
class DC implements Countable,IteratorAggregate,ArrayAccess,JsonSerializable{
 #[\Deprecated("count")] function count():int{return 3;}
 #[\Deprecated("it")] function getIterator():Iterator{return new ArrayIterator([1]);}
 #[\Deprecated("oe")] function offsetExists($o):bool{return true;} #[\Deprecated("og")] function offsetGet($o):mixed{return 1;}
 #[\Deprecated("os")] function offsetSet($o,$v):void{} #[\Deprecated("ou")] function offsetUnset($o):void{}
 #[\Deprecated("js")] function jsonSerialize():mixed{return 1;}}
trait T{#[\Deprecated("tm")] function tm(){return 1;} #[\Deprecated("tsm")] static function tsm(){return 1;}}
class UT{use T;}
class P{#[\Deprecated("pm")] function pm(){return 1;}} class Ch extends P{function viaParent(){return parent::pm();}} class Ov extends P{function pm(){return 2;}}
enum E{case X; #[\Deprecated("em")] function em(){return 1;} #[\Deprecated("es")] static function es(){return 1;}}
t(fn()=>df());
t(fn()=>@df());
t(fn()=>df(...)(2));
t(function(){$f='df';return $f(3);});
t(fn()=>call_user_func('df',4));
t(fn()=>array_map('df',[1,2]));
t(fn()=>dr());
t(fn()=>drec(2));
t(fn()=>iterator_to_array(dgen()));
t(function(){$g=dgen();echo "[made]";return $g->current();});
t(fn()=>(new D)->m());
t(fn()=>D::s());
t(function(){$o=@new D;echo "[n]";return $o();});
t(function(){$o=@new D;return (string)$o;});
t(function(){$o=@new D;return "x$o";});
t(function(){$o=@new D;return $o->zz;});
t(function(){$o=@new D;return strlen($o);});
t(function(){$o=@new D;$o=null;return 1;});
t(fn()=>count(new DC));
t(fn()=>iterator_to_array(new DC));
t(function(){$o=new DC;return [isset($o[1]),$o[1]];});
t(function(){$o=new DC;$o[1]=2;unset($o[1]);return 1;});
t(fn()=>json_encode(new DC));
t(function(){foreach(new DC as $v){} return 1;});
t(fn()=>(new UT)->tm());
t(fn()=>UT::tsm());
t(fn()=>(new Ch)->viaParent());
t(fn()=>(new Ch)->pm());
t(fn()=>(new Ov)->pm());
t(fn()=>E::X->em());
t(fn()=>E::es());
t(fn()=>(new ReflectionFunction('df'))->invoke(9));
t(fn()=>(new ReflectionFunction('df'))->isDeprecated());
t(fn()=>count((new ReflectionFunction('df'))->getAttributes()));
t(fn()=>usort($GLOBALS['ar'],[new UT,'tm']));
t(fn()=>array_filter([1],df(...)));
t(fn()=>is_callable('df'));
