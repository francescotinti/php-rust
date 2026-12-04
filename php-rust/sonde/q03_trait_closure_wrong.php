<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",$e->getLine(),"\n";}}
trait T{function f(self $o){return 1;} public ?self $tp=null; function r(): self|int {return "5";}}
class A{use T; function g(){return fn(self $o)=>3;} function h(){return function(self|int $o){return $o;};} }
class U{}
t(fn()=>(new A)->f(new U));t(function(){$a=new A;$a->tp=new U;});t(fn()=>(new A)->g()(new U));t(fn()=>(new A)->h()("5"));t(fn()=>(new A)->r());t(fn()=>(new A)->f(1));
