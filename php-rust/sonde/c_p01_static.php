<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",$e->getLine(),"\n";}}
class A{static function s(A $x){return 1;} function m(A ...$xs){return count($xs);} function r(A &$x){$x=5;return 2;} function d(A $x=null){return 3;} function n(?A $x){return 4;} function u(A|int $x){return 5;} function un(A|null $x){return 6;}}
class B extends A{} class C{}
t(fn()=>A::s(new A));t(fn()=>A::s(new B));t(fn()=>A::s(new C));t(fn()=>A::s(1));t(fn()=>A::s(null));
t(fn()=>(new A)->m(new A,new B));t(fn()=>(new A)->m(new A,new C));t(fn()=>(new A)->m(new A,"x"));
t(function(){$v=new C;return (new A)->r($v);});t(function(){$v=new A;$r=(new A)->r($v);var_dump($v);return $r;});
t(fn()=>(new A)->d());t(fn()=>(new A)->d(null));t(fn()=>(new A)->d(new C));
t(fn()=>(new A)->n(null));t(fn()=>(new A)->n(0));t(fn()=>(new A)->u("5"));t(fn()=>(new A)->u("a"));t(fn()=>(new A)->u(1.5));t(fn()=>(new A)->u(new C));t(fn()=>(new A)->un(new C));t(fn()=>(new A)->un());