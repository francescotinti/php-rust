<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function L($s,$v=null){global $LOG;$LOG[]=$s;return $v;}
function lg(){global $LOG;$l=$LOG;$LOG=[];return $l;}
function tr($e){return array_map(fn($f)=>($f['class']??'').($f['type']??'').$f['function'].'('.json_encode($f['args']??null).')@'.($f['line']??'-'),array_slice($e->getTrace(),0,2));}
function ca($f){try{return $f();}catch(Throwable $e){return [get_class($e),$e->getMessage(),$e->getLine(),tr($e)];}}
function f($a=1,$b=2){return [$a,$b];}
class C{public $p; function __construct($a=1,$b=2){$this->p=[$a,$b];} function m($a=1,$b=2){return [$a,$b];} static function s($a=1,$b=2){return [$a,$b];}
 static function h($a,$b,$c=3){return [$a,$b,$c,func_get_args()];} static function sv($a=1,...$r){return [$a,$r,func_get_args(),debug_backtrace()[0]['args']];}
 static function g($a,$b=2,...$r){yield [$a,$b,$r];} static function ti(int $a,int ...$r){return [$a,$r];}
 #[\Deprecated("old")] static function dep($a=1,$b=2){return [$a,$b];}
 static function th($a=1,...$r){throw new RuntimeException('in');}
 function __invoke($a=1,...$r){return [$a,$r];}}
class M{function __call($n,$x){return [$n,$x,func_get_args(),debug_backtrace()[0]['args']];} static function __callStatic($n,$x){return [$n,$x,debug_backtrace()[0]['args']];}}
class T{function __call($n,$x){throw new LogicException(json_encode($x));} static function __callStatic($n,$x){throw new LogicException(json_encode($x));}}
$o=new C;$M=new M;$T=new T;$cc='C';$mm='m';$ff='f';$zz='zz';

t(fn()=>ca(fn()=>C::h(...['zz'=>1,5])));
t(fn()=>ca(fn()=>C::sv(...['zz'=>1,5])));
t(fn()=>ca(fn()=>iterator_to_array(C::g(...['zz'=>1,5]))));
t(fn()=>ca(fn()=>C::ti(...['zz'=>1,5])));
t(fn()=>ca(fn()=>C::dep(...['zz'=>1,5])));
t(fn()=>ca(fn()=>C::th(...['zz'=>1,5])));
t(fn()=>ca(fn()=>$M->zz(...['zz'=>1,5])));
t(fn()=>ca(fn()=>M::zz(...['zz'=>1,5])));
t(fn()=>ca(fn()=>$T->zz(...['zz'=>1,5])));
t(fn()=>ca(fn()=>T::zz(...['zz'=>1,5])));
t(fn()=>ca(fn()=>$o(...['zz'=>1,5])));
t(fn()=>ca(fn()=>$M->$zz(...['zz'=>1,5])));
t(fn()=>ca(fn()=>C::h(...['b'=>1],...[5])));
t(fn()=>ca(fn()=>C::sv(...['b'=>1],...[5])));
t(fn()=>ca(fn()=>iterator_to_array(C::g(...['b'=>1],...[5]))));
t(fn()=>ca(fn()=>C::ti(...['b'=>1],...[5])));
t(fn()=>ca(fn()=>C::dep(...['b'=>1],...[5])));
t(fn()=>ca(fn()=>C::th(...['b'=>1],...[5])));
t(fn()=>ca(fn()=>$M->zz(...['b'=>1],...[5])));
t(fn()=>ca(fn()=>M::zz(...['b'=>1],...[5])));
t(fn()=>ca(fn()=>$T->zz(...['b'=>1],...[5])));
t(fn()=>ca(fn()=>T::zz(...['b'=>1],...[5])));
t(fn()=>ca(fn()=>$o(...['b'=>1],...[5])));
t(fn()=>ca(fn()=>$M->$zz(...['b'=>1],...[5])));
t(fn()=>ca(fn()=>C::h(...['b'=>1],...['b'=>2])));
t(fn()=>ca(fn()=>C::sv(...['b'=>1],...['b'=>2])));
t(fn()=>ca(fn()=>iterator_to_array(C::g(...['b'=>1],...['b'=>2]))));
t(fn()=>ca(fn()=>C::ti(...['b'=>1],...['b'=>2])));
t(fn()=>ca(fn()=>C::dep(...['b'=>1],...['b'=>2])));
t(fn()=>ca(fn()=>C::th(...['b'=>1],...['b'=>2])));
t(fn()=>ca(fn()=>$M->zz(...['b'=>1],...['b'=>2])));
t(fn()=>ca(fn()=>M::zz(...['b'=>1],...['b'=>2])));
t(fn()=>ca(fn()=>$T->zz(...['b'=>1],...['b'=>2])));
t(fn()=>ca(fn()=>T::zz(...['b'=>1],...['b'=>2])));
t(fn()=>ca(fn()=>$o(...['b'=>1],...['b'=>2])));
t(fn()=>ca(fn()=>$M->$zz(...['b'=>1],...['b'=>2])));
