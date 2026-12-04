<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class A{} class S{function __toString(){return "9";}}
function f1(float|string $x){return $x;} function f2(A|float $x){return $x;} function f3(float|bool $x){return $x;} function f4(int|string $x){return $x;}
function f5(int|bool $x){return $x;} function f6(string|bool $x){return $x;} function f7(int|float $x){return $x;} function f8(?float $x){return $x;}
function f9(int|float|bool $x){return $x;} function f10(A|int $x){return $x;} function f11(float|null $x){return $x;} function f12(int|A|null $x){return $x;}
t(fn()=>f1(5)); t(fn()=>f2(5)); t(fn()=>f3(5)); t(fn()=>f4(1.5)); t(fn()=>f4(1.0)); t(fn()=>f5(1.5)); t(fn()=>f5("1.5")); t(fn()=>f6(5)); t(fn()=>f6(1.5));
t(fn()=>f7("5")); t(fn()=>f7("5.5")); t(fn()=>f7("1e3")); t(fn()=>f7("abc")); t(fn()=>f7(true)); t(fn()=>f8("5")); t(fn()=>f8(true)); t(fn()=>f9("x")); t(fn()=>f9("5"));
t(fn()=>f10("5")); t(fn()=>f10("5.0")); t(fn()=>f10(5.5)); t(fn()=>f2("5")); t(fn()=>f2(true)); t(fn()=>f2("x")); t(fn()=>f3("5")); t(fn()=>f3("x")); t(fn()=>f3(""));
t(fn()=>f1(true)); t(fn()=>f1(new S)); t(fn()=>f2(new S)); t(fn()=>f11("")); t(fn()=>f12("7")); t(fn()=>f12(7.0)); t(fn()=>f12(false)); t(fn()=>f7(" 5")); t(fn()=>f7("5 "));
t(fn()=>f4(PHP_INT_MAX+1)); t(fn()=>f5(NAN)); t(fn()=>f10(INF)); t(fn()=>f1(PHP_INT_MAX));
