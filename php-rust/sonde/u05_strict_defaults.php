<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class A{}
function d1(float|string $x=1){return $x;} function d2(A|float $x=2){return $x;} function d3(?float $x=3){return $x;} function d4(float|bool $x=4){return $x;}
function d5(float|null|A $x=null){return $x;} function d6(float $x=6){return $x;} const K=7; function d7(float|string $x=K){return $x;}
function d8(float|string $x=PHP_INT_MAX){return $x;} function d9(float|string $x=1+1){return $x;} function d10(float|string ...$x){return $x;}
function d11(float|string &$x){return $x;} function d12(float|A $a, float|string $b=2, float|bool ...$r){return [$a,$b,$r];}
t(fn()=>d1()); t(fn()=>d2()); t(fn()=>d3()); t(fn()=>d4()); t(fn()=>d5()); t(fn()=>d6()); t(fn()=>d7()); t(fn()=>d8()); t(fn()=>d9());
t(fn()=>d10(1,2,"a",3.5)); t(function(){$v=5;d11($v);return $v;}); t(fn()=>d12(1)); t(fn()=>d12(1,2,3,4)); t(fn()=>d12(b:9,a:8));
t(fn()=>d10(...[1,2])); t(fn()=>d10(...['a'=>1])); t(function(){$v=[5];d11($v[0]);return $v;}); t(fn()=>d1(x:3)); t(fn()=>d10(true));
t(function(){$v=null;d11($v);return $v;});
