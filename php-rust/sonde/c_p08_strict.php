<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",$e->getLine(),"\n";}}

class A{function u(A|int $x){return $x;} function f(A|float $x){return $x;} function s(A|string $x){return $x;} function b(A|bool $x){return $x;} public A|int $p=0; public A|string $q=''; }
class S{function __toString(){return "S";}}
t(fn()=>(new A)->u("5"));t(fn()=>(new A)->u(5.0));t(fn()=>(new A)->f(5));t(fn()=>(new A)->s(5));t(fn()=>(new A)->s(new S));t(fn()=>(new A)->b(0));t(fn()=>(new A)->u(true));
t(function(){$a=new A;$a->p="5";});t(function(){$a=new A;$a->q=new S;return $a->q;});t(function(){$a=new A;$a->q=5;});