<?php
namespace Foo\Bar; class A{function f(self $o){return 1;} public self $p; static function s(?self ...$o){return 2;}}
class_alias(A::class,'Al'); class U{}
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",$e->getLine(),"\n";}}
t(fn()=>(new A)->f(new U));t(fn()=>(new \Al)->f(new \Al));t(function(){$a=new A;$a->p=new U;});t(fn()=>A::s(null,new A,new U));t(fn()=>A::s(o:1));
t(fn()=>(new A)->f(new \stdClass));t(fn()=>(new A)->f([]));t(fn()=>(new A)->f(1.5));t(fn()=>(new A)->f(fn()=>1));t(fn()=>(new A)->f(STDIN));t(fn()=>(new A)->f(false));
