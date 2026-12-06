<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function f($a=1,$b=2){return [$a,$b];}
function v($a=1,...$r){return [$a,$r];}
class C{public $p; function __construct($a=1,$b=2){$this->p=[$a,$b];} function m($a=1,$b=2){return [$a,$b];} static function s($a=1,$b=2){return [$a,$b];} function v($a=1,...$r){return [$a,$r];} static function sv($a=1,...$r){return [$a,$r];}
 function __invoke($a=1,$b=2){return [$a,$b];}}
class M{function __call($n,$x){return [$n,$x];} static function __callStatic($n,$x){return [$n,$x];}}
$o=new C;$mm='m';$cc='C';$ff='f';$cl=function($a=1,$b=2){return [$a,$b];};$fc=f(...);$M=new M;
t(fn()=>f(...['b'=>1],...[2,3],b: 4));
t(fn()=>$o->m(...['b'=>1],...[2,3],b: 4));
t(fn()=>C::s(...['b'=>1],...[2,3],b: 4));
t(fn()=>$cc::s(...['b'=>1],...[2,3],b: 4));
t(fn()=>(new C(...['b'=>1],...[2,3],b: 4))->p);
t(fn()=>(new $cc(...['b'=>1],...[2,3],b: 4))->p);
t(fn()=>v(...['b'=>1],...[2,3],b: 4));
t(fn()=>$o->v(...['b'=>1],...[2,3],b: 4));
t(fn()=>C::sv(...['b'=>1],...[2,3],b: 4));
t(fn()=>$M->zz(...['b'=>1],...[2,3],b: 4));
t(fn()=>M::zz(...['b'=>1],...[2,3],b: 4));
t(fn()=>f(...['a'=>1],...[2,3],a: 4));
t(fn()=>$o->m(...['a'=>1],...[2,3],a: 4));
t(fn()=>C::s(...['a'=>1],...[2,3],a: 4));
t(fn()=>$cc::s(...['a'=>1],...[2,3],a: 4));
t(fn()=>(new C(...['a'=>1],...[2,3],a: 4))->p);
t(fn()=>(new $cc(...['a'=>1],...[2,3],a: 4))->p);
t(fn()=>v(...['a'=>1],...[2,3],a: 4));
t(fn()=>$o->v(...['a'=>1],...[2,3],a: 4));
t(fn()=>C::sv(...['a'=>1],...[2,3],a: 4));
t(fn()=>$M->zz(...['a'=>1],...[2,3],a: 4));
t(fn()=>M::zz(...['a'=>1],...[2,3],a: 4));
