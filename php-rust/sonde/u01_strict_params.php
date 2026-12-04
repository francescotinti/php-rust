<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class A{} 
function f1(float|string $x){return $x;} function f2(A|float $x){return $x;} function f3(float|bool $x){return $x;}
function f4(float|array $x){return $x;} function f5(?float $x){return $x;} function f6(float|null|string $x){return $x;}
function f7(int|float $x){return $x;} function f8(float|false $x){return $x;} function f9(float|iterable $x){return $x;}
function f10(float|callable $x){return $x;} function f11(float|object $x){return $x;} function f12(string|bool $x){return $x;}
function f13(float|string|bool $x){return $x;} function f14(float $x){return $x;} function f15(Float|String $x){return $x;}
function f16(FLOAT|INT $x){return $x;} function f17(float|true $x){return $x;}
t(fn()=>f1(5)); t(fn()=>f2(5)); t(fn()=>f3(5)); t(fn()=>f4(5)); t(fn()=>f5(5)); t(fn()=>f6(5)); t(fn()=>f7(5)); t(fn()=>f8(5));
t(fn()=>f9(5)); t(fn()=>f10(5)); t(fn()=>f11(5)); t(fn()=>f12(5)); t(fn()=>f13(5)); t(fn()=>f14(5)); t(fn()=>f15(5)); t(fn()=>f16(5));
t(fn()=>f17(5)); t(fn()=>f1(true)); t(fn()=>f3("5")); t(fn()=>f8(false)); t(fn()=>f8(true)); t(fn()=>f17(false)); t(fn()=>f12(1.5));
t(fn()=>f1(null)); t(fn()=>f6(null)); t(fn()=>f2("x"));
