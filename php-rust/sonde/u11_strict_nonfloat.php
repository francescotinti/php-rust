<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class A{} interface I{} class C extends A implements I{}
function f1(int|string $x){return $x;} function f2(A|int $x){return $x;} function f3(string|bool $x){return $x;} function f4(A|string $x){return $x;}
function f5(int|bool $x){return $x;} function f6(A|I $x){return $x;} function f7(array|bool $x){return $x;} function f8(int|null $x){return $x;}
function f9(A|null|string $x){return $x;} function f10(iterable|int $x){return $x;} function f11(callable|string $x){return $x;} function f12(int|false $x){return $x;}
t(fn()=>f1(1.5)); t(fn()=>f1(1.0)); t(fn()=>f2(1.0)); t(fn()=>f2("1")); t(fn()=>f3(5)); t(fn()=>f3(1.5)); t(fn()=>f4(5)); t(fn()=>f4(new C)); t(fn()=>f5("1")); t(fn()=>f5(1.0));
t(fn()=>f6(new C)); t(fn()=>f6(5)); t(fn()=>f7(5)); t(fn()=>f7(0)); t(fn()=>f8(1.0)); t(fn()=>f8(null)); t(fn()=>f9(5)); t(fn()=>f9(null)); t(fn()=>f10([1])); t(fn()=>f10(1.0));
t(fn()=>f11('strlen')); t(fn()=>f11(5)); t(fn()=>f12(false)); t(fn()=>f12(true)); t(fn()=>f12(0.0));
