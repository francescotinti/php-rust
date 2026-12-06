<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function tr($e){return array_map(fn($f)=>($f['class']??'').($f['function']??'').':'.json_encode($f['args']??null),array_slice($e->getTrace(),0,2));}
function tt(callable $f){try{return $f();}catch(\Throwable $e){return [get_class($e),$e->getMessage(),$e->getLine(),tr($e)];}}
function f($a,$b=2){return 1;} function v($a=1,...$r){return [$a,$r,func_get_args()];}
class C{function m($a,$b=2){return 1;} static function s($a=1,...$r){return [$a,$r,func_get_args(),tr(new Exception)];} function __construct($a=0,...$r){$this->p=[$a,$r];} public $p;}
$o=new C;$c='C';
t(fn()=>tt(fn()=>$o->m(...['b'=>1],...['b'=>2])));
t(fn()=>tt(fn()=>$o->m(...['b'=>1],...['zz'=>2])));
t(fn()=>tt(fn()=>$o->m(...['b'=>1],...[5,6])));
t(fn()=>tt(fn()=>$o->m(...['b'=>1],...[5,6],...['a'=>1])));
t(fn()=>tt(fn()=>C::s(...['x'=>1],...['x'=>2])));
t(fn()=>tt(fn()=>C::s(...['x'=>1],...['y'=>2],...['x'=>3])));
t(fn()=>tt(fn()=>C::s(...['x'=>1],...[5,6])));
t(fn()=>tt(fn()=>C::s(...['x'=>1],...[5,6],...['y'=>2],...[7])));
t(fn()=>tt(fn()=>C::s(...['a'=>1,'x'=>1],...[5,6])));
t(fn()=>tt(fn()=>C::s(...[9],...['x'=>1],...[5,6])));
t(fn()=>tt(fn()=>C::s(9,...['x'=>1],...[5,6])));
t(fn()=>tt(fn()=>C::s(9,8,...['x'=>1],...[5,6],y:3)));
t(fn()=>tt(fn()=>$c::s(...['x'=>1],...[5,6])));
t(fn()=>tt(fn()=>(new C(...['x'=>1],...[5,6]))->p));
t(fn()=>tt(fn()=>(new $c(...['x'=>1],...[5,6]))->p));
t(fn()=>tt(fn()=>(new $c(...['x'=>1],...['x'=>6]))->p));
t(fn()=>tt(fn()=>call_user_func_array('v',['x'=>1,'a'=>2])));
t(fn()=>tt(fn()=>v(...['x'=>1],...[5])));
t(fn()=>tt(fn()=>v(...['x'=>1],...['x'=>5])));
