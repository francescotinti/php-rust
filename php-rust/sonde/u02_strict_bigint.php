<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function f(float|string $x){return $x;} function g(float $x){return $x;} function h(float|bool $x){return $x;}
t(fn()=>f(PHP_INT_MAX)); t(fn()=>f(PHP_INT_MIN)); t(fn()=>f(9007199254740993)); t(fn()=>f(-9007199254740993)); t(fn()=>g(PHP_INT_MAX));
t(fn()=>g(9007199254740993)); t(fn()=>h(PHP_INT_MAX)); t(fn()=>f(0)); t(fn()=>f(-0)); t(fn()=>f(-1)); t(fn()=>gettype(f(1)));
t(fn()=>f(9007199254740992)); t(fn()=>f(0x7fffffff)); t(fn()=>is_float(h(0))); t(fn()=>f(PHP_INT_MAX)===(float)PHP_INT_MAX);
