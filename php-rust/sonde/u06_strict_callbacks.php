<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function f(float|string $x){return $x;} class A{ static function s(float|bool $x){return $x;} function m(A|float $x){return $x;} function __invoke(float|string $x){return $x;} }
t(fn()=>array_map('f',[1,2])); t(fn()=>array_map(fn(float|string $x)=>$x,[1,"a",true])); t(fn()=>call_user_func('f',5)); t(fn()=>call_user_func_array('f',[5]));
t(fn()=>call_user_func('f',true)); t(fn()=>array_map([new A,'m'],[1])); t(fn()=>array_map('A::s',[1,"2"])); t(fn()=>(new A)(5)); t(fn()=>array_map(new A,[5,true]));
t(function(){$a=[3,1,2];usort($a,fn(float|string $x,float|string $y)=>$x<=>$y);return $a;}); t(fn()=>array_filter([1,2],fn(float|bool $x)=>$x>1));
t(fn()=>array_reduce([1,2],fn(float|string $c,float|string $i)=>$c+$i,0)); t(fn()=>(new ReflectionFunction('f'))->invoke(5)); t(fn()=>(new ReflectionFunction('f'))->invoke(true));
t(fn()=>(new ReflectionMethod('A','s'))->invoke(null,5)); t(fn()=>f(...)(5)); t(fn()=>Closure::fromCallable('f')(5)); t(fn()=>('f')(5)); t(fn()=>[new A,'m'](5));
t(fn()=>iterator_to_array(new CallbackFilterIterator(new ArrayIterator([1,2]),fn(float|string $v)=>$v>1))); t(fn()=>array_walk($GLOBALS['zz'],fn(float|string $v)=>$v));
t(fn()=>preg_replace_callback('/a/',fn(array|float $m):float|string=>5,'bab')); t(fn()=>array_map(fn(float|bool $x)=>$x,["1.5"]));
