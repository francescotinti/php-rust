<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function f1(float|string $x){return $x;} function f2(int|float $x){return $x;} function f3(float|bool $x){return $x;} function f4(int|bool $x){return $x;} function f5(float|array $x){return $x;}
function f6(int|float|string $x){return $x;} function f7(bool|string $x){return $x;} function f8(float $x){return $x;} function f9(int $x){return $x;}
t(fn()=>f2("0x1A")); t(fn()=>f2("1_000")); t(fn()=>f2("")); t(fn()=>f2("1.")); t(fn()=>f2(".5")); t(fn()=>f2("-0")); t(fn()=>f2("9223372036854775808")); t(fn()=>f2("5abc"));
t(fn()=>f3("0")); t(fn()=>f3("0.0")); t(fn()=>f3("abc")); t(fn()=>f3([])); t(fn()=>f4("0")); t(fn()=>f4("1.0")); t(fn()=>f4("1.5")); t(fn()=>f4("abc")); t(fn()=>f4(0.0)); t(fn()=>f4(1.5));
t(fn()=>f5("5")); t(fn()=>f5(true)); t(fn()=>f5("x")); t(fn()=>f6(true)); t(fn()=>f6(null)); t(fn()=>f7(0)); t(fn()=>f7(0.5)); t(fn()=>f8("1e2")); t(fn()=>f8("5 apples")); t(fn()=>f9("5.0")); t(fn()=>f9("5.5")); t(fn()=>f9(5.5)); t(fn()=>f9(true));
t(fn()=>f1(false)); t(fn()=>f8(false)); t(fn()=>f9(1e30)); t(fn()=>f4(1e30)); t(fn()=>f2(false));
