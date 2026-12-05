<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):preg_replace('/\s+/',' ',var_export($r,true)),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function L(...$a){global $LOG;$LOG[]=implode(",",array_map(fn($x)=>is_scalar($x)||$x===null?var_export($x,true):gettype($x),$a));return $a[0]??null;}
function lg(){global $LOG;$r=implode("|",$LOG??[]);$LOG=[];return $r;}

function f($a,$b=2,...$r){return [$a,$b,$r];}
function g($a,$b){return [$a,$b];}
function h(int $a,&$b,$c=3){$b=9;return [$a,$b,$c];}
class K{function __construct(public $a,public $b=2){} function m($a,$b){return [$a,$b];} static function s($a,$b){return [$a,$b];} function __invoke($a,$b){return [$a,$b];}}
t(fn()=>(new ReflectionFunction('g'))->invoke(b:1,a:2));
t(fn()=>(new ReflectionFunction('g'))->invoke(b:1));
t(fn()=>(new ReflectionFunction('g'))->invoke(1,b:2));
t(fn()=>(new ReflectionFunction('g'))->invoke(...['b'=>1,'a'=>2]));
t(fn()=>(new ReflectionFunction('f'))->invoke(...['a'=>1,'z'=>2]));
t(fn()=>(new ReflectionMethod('K','m'))->invoke(new K(1),b:1,a:2));
t(fn()=>(new ReflectionMethod('K','m'))->invoke(new K(1),b:1));
t(fn()=>(new ReflectionMethod('K','s'))->invoke(null,b:1,a:2));
t(fn()=>(new ReflectionClass('K'))->newInstance(b:1,a:2)->a);
t(fn()=>(new ReflectionClass('K'))->newInstance(b:1));
t(fn()=>(new ReflectionClass('K'))->newInstance(...['b'=>5,'a'=>6])->b);
t(function(){$c=g(...);return $c->__invoke(b:1,a:2);});
t(function(){$c=g(...);return $c->__invoke(b:1);});
t(function(){$c=g(...);return $c->__invoke(...['b'=>1,'a'=>2]);});
t(function(){$c=function($a,$b){return [$a,$b];};return $c->__invoke(b:1);});
t(function(){$c=function($a,$b){return [$a,$b];};return $c->__invoke(...['b'=>1]);});
t(function(){$c=function($a,$b){return [$a,$b];};return $c->__invoke(...['a'=>1]);});
t(function(){$c=function($a,$b){return [$a,$b,get_class($this)];};return $c->call(new K(1),b:1,a:2);});
t(function(){$c=function($a,$b){return [$a,$b];};return $c->bindTo(new K(1))(...['b'=>1,'a'=>3]);});
t(function(){$c=function($a,$b){return [$a,$b];};return $c->bindTo(new K(1))(...['b'=>1]);});
t(function(){$c=Closure::fromCallable('g');return $c(...['b'=>1]);});
t(function(){$c=Closure::fromCallable([new K(1),'m']);return $c(...['b'=>1]);});
t(function(){$c=Closure::fromCallable('K::s');return $c(...['b'=>1,'a'=>0]);});
t(function(){$c=(new K(1))->m(...);return $c(...['b'=>1]);});
t(function(){$c=K::s(...);return $c(...['a'=>1]);});
t(function(){$f=new Fiber(function($a,$b){return [$a,$b];});$f->start(b:1,a:2);return $f->getReturn();});
t(function(){$f=new Fiber(function($a,$b){return [$a,$b];});$f->start(b:1);return $f->getReturn();});
t(function(){$f=new Fiber(function($a,$b){return [$a,$b];});$f->start(...['b'=>1,'a'=>2]);return $f->getReturn();});
t(function(){$f=new Fiber('g');$f->start(1);return $f->getReturn();});
t(function(){$x=1;return [(new ReflectionFunction('h'))->invokeArgs([1,&$x]),$x];});
t(function(){$x=1;return [call_user_func_array([new ReflectionFunction('h'),'invoke'],[1,&$x]),$x];});
t(fn()=>iterator_to_array((function($a,$b){yield $a;yield $b;})(...['b'=>1,'a'=>2])));
t(fn()=>array_map('call_user_func_array',['g','f'],[['b'=>1,'a'=>2],['a'=>1,'k'=>3]]));
t(fn()=>array_map('call_user_func_array',['g'],[['b'=>1]]));
t(fn()=>call_user_func('call_user_func_array','g',['b'=>1]));
t(fn()=>call_user_func_array('call_user_func_array',['g',['b'=>1]]));
t(fn()=>call_user_func_array('call_user_func_array',['callback'=>'g','args'=>['b'=>1,'a'=>5]]));
t(fn()=>call_user_func_array('call_user_func',['g','b'=>1,'a'=>5]));
t(fn()=>call_user_func_array('call_user_func',['callback'=>'g','b'=>1]));
t(fn()=>call_user_func_array('array_map',['callback'=>fn($x)=>$x*2,'array'=>[1,2]]));
t(fn()=>call_user_func_array('usort',[[3,1],'callback'=>fn($a,$b)=>$a<=>$b]));
