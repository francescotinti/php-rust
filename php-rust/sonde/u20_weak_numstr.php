<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function a(int|float $x){return $x;} function b(int|float|null $x){return $x;} function c(int|float|bool $x){return $x;} function d(float|int|string $x){return $x;}
class P{ public int|float $n=0; public static int|float $s=0; function __construct(public int|float $q=0){} } function r():int|float{return "5.5";} function r2():int|float{return "1e2";} function r3():int|float|null{return ".5";}
t(fn()=>a("5.5")); t(fn()=>a(".5")); t(fn()=>a("1e3")); t(fn()=>a("1.0")); t(fn()=>a("-1.5")); t(fn()=>a("0.0")); t(fn()=>a("1E-2")); t(fn()=>a("12345678901234567890"));
t(fn()=>b("5.5")); t(fn()=>c("5.5")); t(fn()=>d("5.5")); t(fn()=>r()); t(fn()=>r2()); t(fn()=>r3()); t(function(){$o=new P;$o->n="5.5";return $o->n;}); t(fn()=>(new P("2.5"))->q);
t(function(){$o=new P;$o->n="1e1";return $o->n;}); t(fn()=>array_map(fn(int|float $x)=>$x,["2.5","3","4.0"])); t(fn()=>a("5")); t(fn()=>a(" 5.5")); t(fn()=>a("5.5 ")); t(fn()=>a(true));
t(fn()=>array_sum(array_map('a',["0.1","0.2"]))); t(fn()=>a("1.5")*2); t(fn()=>(fn(int|float ...$v)=>$v)("1.5","2"));
