<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function f1($a,&...$r){return 1;}
function f2(&$x){return 1;}
function m1($a,$b){return f1(...['p'=>2],...[1]);}
function m2($a,$b){return f1(...[1,2]);}
function m3($a,$b){$v=[1];return f2(...$v);}
class K{function m($a,$b,...$r){return f1(...['p'=>2],...$r);} static function s($a,$b){return f1(...[1]);}}
t(fn()=>m1(b:1));
t(fn()=>m2(b:1));
t(fn()=>m3(b:1));
t(fn()=>(new K)->m(b:1));
t(fn()=>(new K)->m(...['b'=>1]));
t(fn()=>K::s(b:1));
t(fn()=>call_user_func_array('m1',['b'=>1]));
t(fn()=>m1(1));
t(fn()=>m1());
t(fn()=>m1(1,2));
