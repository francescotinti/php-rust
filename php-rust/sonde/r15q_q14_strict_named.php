<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):preg_replace('/\s+/',' ',var_export($r,true)),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function L(...$a){global $LOG;$LOG[]=implode(",",array_map(fn($x)=>is_scalar($x)||$x===null?var_export($x,true):gettype($x),$a));return $a[0]??null;}
function lg(){global $LOG;$r=implode("|",$LOG??[]);$LOG=[];return $r;}

function sf(float|string $a,float|string $b="d",float|string ...$r){return var_export([$a,$b,$r],true);}
function sr(float|string &$a,$b=1){return var_export($a,true);}
function sn(?float $a,int|float $b,SW|float|null $c=null){return var_export([$a,$b,$c],true);}
class SW{function __construct(public float|string $p=1,public float|bool $q=false,public readonly float|array $r=[]){} function m(float|string $a){return var_export($a,true);} static function s(float|string ...$r){return var_export($r,true);}
 function __invoke(float|string $a,$b=2){return var_export($a,true);} function __call($n,$a){return var_export($a,true);}}
t(fn()=>sf(5));
t(fn()=>sf(b:5,a:6));
t(fn()=>sf(1,2,3,4));
t(fn()=>sf(a:1,z:2));
t(fn()=>sf(...[1,2,3]));
t(fn()=>sf(...['b'=>1,'a'=>2,'k'=>3]));
t(fn()=>sf(b:5));
t(fn()=>sf(true));
t(fn()=>sf(a:null));
t(fn()=>call_user_func_array('sf',['b'=>1,'a'=>2,'k'=>3]));
t(fn()=>call_user_func_array('sf',[1,2,3]));
t(fn()=>call_user_func('sf',1,2,3));
t(fn()=>array_map('sf',[1],[2]));
t(function(){$f='sf';return $f(...['b'=>1,'a'=>2,'k'=>3]);});
t(function(){$f=sf(...);return $f(...["b"=>1,"a"=>2]);});
t(function(){$x=5;return [sr($x),$x];});
t(function(){$x=5;return [sr(b:1,a:$x),$x];});
t(function(){$x=5;return [call_user_func_array('sr',[&$x]),$x];});
t(function(){$x=5;return [call_user_func_array('sr',['a'=>&$x]),$x];});
t(function(){$x=5;return [@call_user_func_array('sr',['a'=>$x]),$x];});
t(function(){$x=5;$f='sr';return [$f(...['a'=>&$x]),$x];});
t(fn()=>sn(5,5));
t(fn()=>sn(b:5,a:5));
t(fn()=>sn(null,5,5));
t(fn()=>sn(c:5,b:1.5,a:null));
t(fn()=>sn(b:"5",a:1));
t(fn()=>var_export((array)new SW(5,5,5),true));
t(fn()=>var_export((array)new SW(r:5,q:6),true));
t(fn()=>var_export((array)new SW(...['q'=>1,'p'=>2]),true));
t(fn()=>var_export((array)new SW(q:"x"),true));
t(fn()=>(new SW)->m(5));
t(fn()=>(new SW)->m(a:5));
t(fn()=>(new SW)->m(...['a'=>5]));
t(fn()=>SW::s(1,2));
t(fn()=>SW::s(x:1,y:2));
t(fn()=>SW::s(...['x'=>1,2]));
t(fn()=>(new SW)(5));
t(fn()=>call_user_func_array(new SW,['a'=>5]));
t(fn()=>call_user_func_array(new SW,['b'=>5]));
t(fn()=>call_user_func_array([new SW,'m'],['a'=>5]));
t(fn()=>call_user_func_array([new SW,'zz'],['a'=>5,'b'=>6]));
t(fn()=>call_user_func_array('SW::s',['a'=>5,'b'=>"6"]));
t(fn()=>(new ReflectionClass('SW'))->newInstance(5,5)->p);
t(fn()=>(new ReflectionMethod('SW','m'))->invoke(new SW,5));
t(function(){$o=new SW;$o->p=5;$o->q=5;return var_export([$o->p,$o->q],true);});
t(function(){$o=new SW;$o->r=5;return 1;});
t(function(){$c=fn(float|string $a=5,float|int $b=6)=>var_export([$a,$b],true);return $c();});
t(function(){$c=fn(float|string $a=5,float|int $b=6)=>var_export([$a,$b],true);return $c(...["b"=>7]);});
t(function(){$c=function(float|string $a,float|string $b)use(&$c){return var_export([$a,$b],true);};return $c(...['b'=>1,'a'=>2]);});
