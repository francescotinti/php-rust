<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",$e->getLine(),"\n";}}
interface I{function eq(self $o);static function mk(self $o);}
class X implements I{function eq(I $o){return 1;}static function mk(I $o){return 2;}}
class Y implements I{function eq(I $o){return 1;}static function mk(I $o){return 2;}}
abstract class AB{abstract function f(self $o); function g(self $o){return 7;}}
class K extends AB{function f(AB $o){return 8;}} class L extends AB{function f(AB $o){return 9;}}
t(fn()=>(new X)->eq(new Y));t(fn()=>(new X)->eq(new K));t(fn()=>X::mk(new Y));
t(fn()=>(new K)->f(new L));t(fn()=>(new K)->g(new L));t(fn()=>(new K)->g(new X));t(fn()=>(new K)->g(3));
interface J{const C=1; public static function z(self $a=null);}
class Z implements J{static function z(?J $a=null){return 1;}} t(fn()=>Z::z());t(fn()=>Z::z(new X));