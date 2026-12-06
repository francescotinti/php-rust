<?php declare(strict_types=1);
function t(callable $f){static $n=0;$n++;try{$r=$f();echo "#$n ok ",json_encode(is_object($r)?get_object_vars($r):$r),"\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
class C1{function __construct(public self|float $a,string &$b){}}
class C6{function m(self|float $a,iterable &$b){return [$a,$b];}}
t(fn()=>new C1(...[7,1]));
t(function(){$c='C1';return new $c(...[1,'b'=>7]);});
t(fn()=>(new C6)->m(...[1,'5']));
class C2{function __construct(public float|string $a,int &$b=0,public ?C2 $n=null){} static function s(self|float $a,array &$b){return [$a,$b];}}
t(fn()=>new C2(...[7,'q']));
t(fn()=>new C2(...[7,'b'=>'q']));
t(fn()=>C2::s(...[7,5]));
t(fn()=>C2::s(...['b'=>5,'a'=>7]));
t(fn()=>call_user_func_array('C2::s',[7,5]));
t(fn()=>call_user_func_array('C2::s',['b'=>5,'a'=>7]));
t(function(){$x=[1];return C2::s(...[7,&$x]);});
t(function(){$x=5;return C2::s(...[7,&$x]);});
