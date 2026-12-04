<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",$e->getLine(),"\n";}}
interface I{} class A implements I{function f(self&I $o){return 1;} function g((self&I)|null $o){return 2;} function h(self|I $o){return 3;} public (self&I)|int $p=0;}
class B implements I{} class C extends A{}
t(fn()=>(new A)->f(new B));t(fn()=>(new A)->f(new C));t(fn()=>(new A)->g(new B));t(fn()=>(new A)->g(null));t(fn()=>(new A)->h(new B));t(fn()=>(new A)->h(1));t(function(){$a=new A;$a->p=new B;});t(function(){$a=new A;$a->p="4";return $a->p;});
