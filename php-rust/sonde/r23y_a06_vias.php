<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function f($a=1,$b=2){return [$a,$b];}
function v($a=1,...$r){return [$a,$r];}
class C{public $p; function __construct($a=1,$b=2){$this->p=[$a,$b];} function m($a=1,$b=2){return [$a,$b];} static function s($a=1,$b=2){return [$a,$b];} function v($a=1,...$r){return [$a,$r,func_get_args()];} static function sv($a=1,...$r){return [$a,$r];}
 function __invoke($a=1,$b=2){return [$a,$b];}}
class M{function __call($n,$x){return [$n,$x,func_get_args()];} static function __callStatic($n,$x){return [$n,$x];}}
class X extends Exception{} class AO extends ArrayObject{}
$o=new C;$mm='m';$cc='C';$ff='f';$M=new M;$nul=null;

t(fn()=>[$o,'m'](...['b'=>1,5],...[6],...['a'=>2]));
t(fn()=>[$o,'v'](...['b'=>1,5],...[6],...['a'=>2]));
t(fn()=>'C::s'(...['b'=>1,5],...[6],...['a'=>2]));
t(fn()=>['C','sv'](...['b'=>1,5],...[6],...['a'=>2]));
t(fn()=>[$M,'zz'](...['b'=>1,5],...[6],...['a'=>2]));
t(fn()=>['M','zz'](...['b'=>1,5],...[6],...['a'=>2]));
t(fn()=>'M::zz'(...['b'=>1,5],...[6],...['a'=>2]));
t(fn()=>($M->zz(...))(...['b'=>1,5],...[6],...['a'=>2]));
t(fn()=>(M::zz(...))(...['b'=>1,5],...[6],...['a'=>2]));
t(fn()=>Closure::fromCallable([$M,'zz'])(...['b'=>1,5],...[6],...['a'=>2]));
t(fn()=>($o->v(...))(...['b'=>1,5],...[6],...['a'=>2]));
t(fn()=>(C::sv(...))(...['b'=>1,5],...[6],...['a'=>2]));
t(fn()=>$o?->m(...['b'=>1,5],...[6],...['a'=>2]));
t(fn()=>$o?->v(...['b'=>1,5],...[6],...['a'=>2]));
t(fn()=>$M?->zz(...['b'=>1,5],...[6],...['a'=>2]));
t(fn()=>$nul?->m(...['b'=>1,5],...[6],...['a'=>2]));
t(fn()=>($o->m(...))->__invoke(...['b'=>1,5],...[6],...['a'=>2]));
t(fn()=>(new X(...['b'=>1,5],...[6],...['a'=>2]))->getMessage());
t(fn()=>count(new AO(...['b'=>1,5],...[6],...['a'=>2])));
