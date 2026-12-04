<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class A{function f(self|float $x){return $x;} function g(?float $x){return $x;} function h(int|float $x){return $x;} function k(float|string $x){return $x;} function n(self|float|null $x){return $x;} public self|float $p=0.0; public ?float $pf=null;}
class D{function __construct(public self|float $q=1){}}
t(fn()=>(new A)->f(5));t(fn()=>(new A)->g(5));t(fn()=>(new A)->h(5));t(fn()=>(new A)->k(5));t(fn()=>(new A)->n(7));t(function(){$a=new A;$a->p=5;return $a->p;});t(function(){$a=new A;$a->pf=5;return $a->pf;});t(fn()=>(new D)->q);t(fn()=>(new D(3))->q);
