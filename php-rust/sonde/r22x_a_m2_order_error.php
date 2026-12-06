<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function f($a=1,$b=2){return [$a,$b];}
function v($a=1,...$r){return [$a,$r];}
class C{public $p; function __construct($a=1,$b=2){$this->p=[$a,$b];} function m($a=1,$b=2){return [$a,$b];} static function s($a=1,$b=2){return [$a,$b];} function v($a=1,...$r){return [$a,$r];} static function sv($a=1,...$r){return [$a,$r];}
 function __invoke($a=1,$b=2){return [$a,$b];}}
class M{function __call($n,$x){return [$n,$x];} static function __callStatic($n,$x){return [$n,$x];}}
$o=new C;$mm='m';$cc='C';$ff='f';$cl=function($a=1,$b=2){return [$a,$b];};$fc=f(...);$M=new M;
t(fn()=>f(...['zz'=>1,5]));
t(fn()=>$ff(...['zz'=>1,5]));
t(fn()=>$cl(...['zz'=>1,5]));
t(fn()=>$fc(...['zz'=>1,5]));
t(fn()=>$o->m(...['zz'=>1,5]));
t(fn()=>C::s(...['zz'=>1,5]));
t(fn()=>$o->$mm(...['zz'=>1,5]));
t(fn()=>$cc::s(...['zz'=>1,5]));
t(fn()=>(new C(...['zz'=>1,5]))->p);
t(fn()=>(new $cc(...['zz'=>1,5]))->p);
t(fn()=>$o(...['zz'=>1,5]));
t(fn()=>v(...['zz'=>1,5]));
t(fn()=>$o->v(...['zz'=>1,5]));
t(fn()=>C::sv(...['zz'=>1,5]));
t(fn()=>$M->zz(...['zz'=>1,5]));
t(fn()=>M::zz(...['zz'=>1,5]));
t(fn()=>f(...[3,'a'=>4,5]));
t(fn()=>$ff(...[3,'a'=>4,5]));
t(fn()=>$cl(...[3,'a'=>4,5]));
t(fn()=>$fc(...[3,'a'=>4,5]));
t(fn()=>$o->m(...[3,'a'=>4,5]));
t(fn()=>C::s(...[3,'a'=>4,5]));
t(fn()=>$o->$mm(...[3,'a'=>4,5]));
t(fn()=>$cc::s(...[3,'a'=>4,5]));
t(fn()=>(new C(...[3,'a'=>4,5]))->p);
t(fn()=>(new $cc(...[3,'a'=>4,5]))->p);
t(fn()=>$o(...[3,'a'=>4,5]));
t(fn()=>v(...[3,'a'=>4,5]));
t(fn()=>$o->v(...[3,'a'=>4,5]));
t(fn()=>C::sv(...[3,'a'=>4,5]));
t(fn()=>$M->zz(...[3,'a'=>4,5]));
t(fn()=>M::zz(...[3,'a'=>4,5]));
t(fn()=>f(...[3],...['a'=>4,5]));
t(fn()=>$ff(...[3],...['a'=>4,5]));
t(fn()=>$cl(...[3],...['a'=>4,5]));
t(fn()=>$fc(...[3],...['a'=>4,5]));
t(fn()=>$o->m(...[3],...['a'=>4,5]));
t(fn()=>C::s(...[3],...['a'=>4,5]));
t(fn()=>$o->$mm(...[3],...['a'=>4,5]));
t(fn()=>$cc::s(...[3],...['a'=>4,5]));
t(fn()=>(new C(...[3],...['a'=>4,5]))->p);
t(fn()=>(new $cc(...[3],...['a'=>4,5]))->p);
t(fn()=>$o(...[3],...['a'=>4,5]));
t(fn()=>v(...[3],...['a'=>4,5]));
t(fn()=>$o->v(...[3],...['a'=>4,5]));
t(fn()=>C::sv(...[3],...['a'=>4,5]));
t(fn()=>$M->zz(...[3],...['a'=>4,5]));
t(fn()=>M::zz(...[3],...['a'=>4,5]));
t(fn()=>f(...['b'=>1],...['b'=>4,5]));
t(fn()=>$ff(...['b'=>1],...['b'=>4,5]));
t(fn()=>$cl(...['b'=>1],...['b'=>4,5]));
t(fn()=>$fc(...['b'=>1],...['b'=>4,5]));
t(fn()=>$o->m(...['b'=>1],...['b'=>4,5]));
t(fn()=>C::s(...['b'=>1],...['b'=>4,5]));
t(fn()=>$o->$mm(...['b'=>1],...['b'=>4,5]));
t(fn()=>$cc::s(...['b'=>1],...['b'=>4,5]));
t(fn()=>(new C(...['b'=>1],...['b'=>4,5]))->p);
t(fn()=>(new $cc(...['b'=>1],...['b'=>4,5]))->p);
t(fn()=>$o(...['b'=>1],...['b'=>4,5]));
t(fn()=>v(...['b'=>1],...['b'=>4,5]));
t(fn()=>$o->v(...['b'=>1],...['b'=>4,5]));
t(fn()=>C::sv(...['b'=>1],...['b'=>4,5]));
t(fn()=>$M->zz(...['b'=>1],...['b'=>4,5]));
t(fn()=>M::zz(...['b'=>1],...['b'=>4,5]));
