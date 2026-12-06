<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function f($a=1,$b=2){return [$a,$b];}
function v($a=1,...$r){return [$a,$r];}
class C{public $p; function __construct($a=1,$b=2){$this->p=[$a,$b];} function m($a=1,$b=2){return [$a,$b];} static function s($a=1,$b=2){return [$a,$b];} function v($a=1,...$r){return [$a,$r];} static function sv($a=1,...$r){return [$a,$r];}
 function __invoke($a=1,$b=2){return [$a,$b];}}
class M{function __call($n,$x){return [$n,$x];} static function __callStatic($n,$x){return [$n,$x];}}
$o=new C;$mm='m';$cc='C';$ff='f';$cl=function($a=1,$b=2){return [$a,$b];};$fc=f(...);$M=new M;
t(fn()=>f(...["\0"=>5]));
t(fn()=>$ff(...["\0"=>5]));
t(fn()=>$cl(...["\0"=>5]));
t(fn()=>$fc(...["\0"=>5]));
t(fn()=>$o->m(...["\0"=>5]));
t(fn()=>C::s(...["\0"=>5]));
t(fn()=>$o->$mm(...["\0"=>5]));
t(fn()=>$cc::s(...["\0"=>5]));
t(fn()=>(new C(...["\0"=>5]))->p);
t(fn()=>(new $cc(...["\0"=>5]))->p);
t(fn()=>$o(...["\0"=>5]));
t(fn()=>call_user_func_array('f',["\0"=>5]));
t(fn()=>call_user_func_array([$o,'m'],["\0"=>5]));
t(fn()=>v(...["\0"=>5]));
t(fn()=>$o->v(...["\0"=>5]));
t(fn()=>C::sv(...["\0"=>5]));
t(fn()=>$M->zz(...["\0"=>5]));
t(fn()=>M::zz(...["\0"=>5]));
t(fn()=>f(...[7,"\0"=>5]));
t(fn()=>$ff(...[7,"\0"=>5]));
t(fn()=>$cl(...[7,"\0"=>5]));
t(fn()=>$fc(...[7,"\0"=>5]));
t(fn()=>$o->m(...[7,"\0"=>5]));
t(fn()=>C::s(...[7,"\0"=>5]));
t(fn()=>$o->$mm(...[7,"\0"=>5]));
t(fn()=>$cc::s(...[7,"\0"=>5]));
t(fn()=>(new C(...[7,"\0"=>5]))->p);
t(fn()=>(new $cc(...[7,"\0"=>5]))->p);
t(fn()=>$o(...[7,"\0"=>5]));
t(fn()=>call_user_func_array('f',[7,"\0"=>5]));
t(fn()=>call_user_func_array([$o,'m'],[7,"\0"=>5]));
t(fn()=>v(...[7,"\0"=>5]));
t(fn()=>$o->v(...[7,"\0"=>5]));
t(fn()=>C::sv(...[7,"\0"=>5]));
t(fn()=>$M->zz(...[7,"\0"=>5]));
t(fn()=>M::zz(...[7,"\0"=>5]));
t(fn()=>f(...["b"=>7,"\0"=>5]));
t(fn()=>$ff(...["b"=>7,"\0"=>5]));
t(fn()=>$cl(...["b"=>7,"\0"=>5]));
t(fn()=>$fc(...["b"=>7,"\0"=>5]));
t(fn()=>$o->m(...["b"=>7,"\0"=>5]));
t(fn()=>C::s(...["b"=>7,"\0"=>5]));
t(fn()=>$o->$mm(...["b"=>7,"\0"=>5]));
t(fn()=>$cc::s(...["b"=>7,"\0"=>5]));
t(fn()=>(new C(...["b"=>7,"\0"=>5]))->p);
t(fn()=>(new $cc(...["b"=>7,"\0"=>5]))->p);
t(fn()=>$o(...["b"=>7,"\0"=>5]));
t(fn()=>call_user_func_array('f',["b"=>7,"\0"=>5]));
t(fn()=>call_user_func_array([$o,'m'],["b"=>7,"\0"=>5]));
t(fn()=>v(...["b"=>7,"\0"=>5]));
t(fn()=>$o->v(...["b"=>7,"\0"=>5]));
t(fn()=>C::sv(...["b"=>7,"\0"=>5]));
t(fn()=>$M->zz(...["b"=>7,"\0"=>5]));
t(fn()=>M::zz(...["b"=>7,"\0"=>5]));
