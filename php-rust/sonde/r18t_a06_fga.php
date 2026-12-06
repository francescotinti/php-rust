<?php
function x($v){return is_float($v)?'f('.var_export($v,true).')':(is_object($v)?get_class($v):(is_array($v)?'['.implode(',',array_map(fn($k,$e)=>(is_int($k)?'':$k.'=>').x($e),array_keys($v),$v)).']':var_export($v,true)));}
function tr($e){return implode(' < ',array_map(fn($f)=>(isset($f['class'])?$f['class'].$f['type']:'').$f['function'].'@'.($f['line']??'-').'('.(isset($f['args'])?implode(',',array_map('x',$f['args'])):'').')',array_slice($e->getTrace(),0,-2)));}
function t($f){static $n=0;$n++;echo "#$n ";try{$r=x($f());}catch(Throwable $e){$r=get_class($e).': '.$e->getMessage().' L'.$e->getLine().' '.basename($e->getFile()).' T['.tr($e).']';}echo $r,"\n";}

function a1($a,$b=2,$c=3){return [func_get_args(),func_num_args()];}
function a2($a,$b=2){unset($a);return [func_get_args(),func_num_args(),@func_get_arg(0)];}
function a3($a,$b=2){$a='z';$b='y';return func_get_args();}
function a4($a,...$r){unset($r);return [func_get_args(),func_num_args()];}
function a5($a,...$r){$r[]=9;return [func_get_args(),func_num_args()];}
function a6(&$a,$b=2){$a=5;return func_get_args();}
function a7(){return [func_get_args(),func_num_args()];}
function a8($a){return func_get_arg(1);}
function a9($a){return func_get_arg(-1);}
function a10($a,$b){unset($a,$b);return func_get_arg(1);}
function g(){yield func_get_args();yield func_num_args();}
class C{function m($a,$b=2){unset($b);return func_get_args();} static function s(){return func_get_args();} function __call($n,$a){return [$n,$a,func_get_args()];} static function __callStatic($n,$a){return [$n,func_num_args()];}}
t(fn()=>a1(1));
t(fn()=>a1(1,2,3,4,5));
t(fn()=>a1(1,c:5));
t(fn()=>a2(1));
t(fn()=>a2(1,2));
t(fn()=>a3(1));
t(fn()=>a3(1,2));
t(fn()=>a3(b:2,a:1));
t(fn()=>a4(1,2,3));
t(fn()=>a4(1));
t(fn()=>a5(1,2));
t(function(){$v=1;return [a6($v),$v];});
t(fn()=>a7());
t(fn()=>a7(1,2,3));
t(fn()=>a7(...[1,2]));
t(fn()=>a8(1,2));
t(fn()=>a8(1));
t(fn()=>a9(1));
t(fn()=>a10(1,2));
t(fn()=>iterator_to_array(g(1,2,3)));
t(fn()=>(new C)->m(1,2,3));
t(fn()=>(new C)->m(1));
t(fn()=>C::s(1,2));
t(fn()=>(new C)->zz(1,2));
t(fn()=>C::zz(1,2));
t(fn()=>call_user_func_array('a1',[1,2,3,4]));
t(fn()=>call_user_func_array('a1',[1,'c'=>4]));
t(fn()=>call_user_func_array('a7',[1,'c'=>4]));
t(fn()=>call_user_func_array([new C,'m'],[1,2,3]));
t(fn()=>call_user_func_array('a2',['a'=>1]));
t(fn()=>array_map('a7',[1,2],[3,4]));
t(fn()=>array_map('a2',[1,2]));
t(fn()=>(function(){return func_get_args();})(1,2));
t(fn()=>(function($a,$b=1){unset($a);return func_get_args();})(1,2,3));
t(fn()=>(fn($a)=>func_get_args())(1,2));
t(function(){$f=a2(...);return $f(1,2,3);});
