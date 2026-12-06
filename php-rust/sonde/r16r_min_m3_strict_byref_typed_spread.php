<?php declare(strict_types=1);
function t(callable $f){static $n=0;$n++;try{$r=$f();echo "#$n ok ",json_encode(is_object($r)?get_object_vars($r):$r),"\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
class C1{function __construct(public self|float $a,string &$b){}}
class C6{function m(self|float $a,iterable &$b){return [$a,$b];}}
t(fn()=>new C1(...[7,1]));
t(function(){$c='C1';return new $c(...[1,'b'=>7]);});
t(fn()=>(new C6)->m(...[1,'5']));
