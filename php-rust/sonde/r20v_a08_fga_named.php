<?php
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='bt')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function bt(){return fr(debug_backtrace());}
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();if($r instanceof Generator)$r=iterator_to_array($r,false);echo "ok ",json_encode(nz($r)),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",$e->getLine()," <",fr($e->getTrace()),">\n";}}
function a1(...$r){return [func_num_args(),func_get_args(),@func_get_arg(0),@func_get_arg(1),@func_get_arg(2)];}
function a2($a,...$r){return [func_num_args(),func_get_args(),@func_get_arg(0),@func_get_arg(1),@func_get_arg(2)];}
function a3($a=7,$b=8,...$r){return [func_num_args(),func_get_args(),@func_get_arg(1),@func_get_arg(2),@func_get_arg(3)];}
function a4(...$r){$r['k']='w';$r[]='n';return [func_num_args(),func_get_args()];}
function a5(...$r){unset($r['k']);return [func_num_args(),func_get_args(),bt()];}
function a6(...$r){$r=['k'=>'new'];return [func_num_args(),func_get_args(),bt()];}
class A{function m(...$r){return [func_num_args(),func_get_args()];} static function s($a=1,...$r){return [func_num_args(),func_get_args()];} function __invoke(...$r){return [func_num_args(),func_get_args()];}}
t(fn()=>a1(k:1));
t(fn()=>a1(1,k:2));
t(fn()=>a1(1,2,k:3,j:4));
t(fn()=>a1(...[1,'k'=>2]));
t(fn()=>a1(...[1],...['k'=>2]));
t(fn()=>call_user_func_array('a1',[1,'k'=>2]));
t(fn()=>a2(1,k:2));
t(fn()=>a2(1,2,k:3));
t(fn()=>a2(a:1,k:3));
t(fn()=>a2(k:3,a:1));
t(fn()=>a3(k:3));
t(fn()=>a3(1,k:3));
t(fn()=>a3(1,2,k:3));
t(fn()=>a3(1,2,3,k:3));
t(fn()=>a3(1,2,3,4,k:3,j:5));
t(fn()=>a4());
t(fn()=>a4(k:1));
t(fn()=>a4(1,k:1));
t(fn()=>a4(1,j:1));
t(fn()=>a5(k:1));
t(fn()=>a5(1,k:1));
t(fn()=>a5(1,k:1,j:2));
t(fn()=>a6(k:1));
t(fn()=>a6(1,k:1));
t(fn()=>a6(1,j:1));
t(fn()=>(new A)->m(1,k:2));
t(fn()=>(new A)->m(k:2));
t(fn()=>A::s(k:2));
t(fn()=>A::s(1,2,k:2));
t(fn()=>(new A)(...[1,'k'=>2]));
t(fn()=>call_user_func_array(new A,[1,2,'k'=>2]));
t(fn()=>call_user_func_array([new A,'m'],['k'=>2,'j'=>3]));
t(fn()=>call_user_func_array('A::s',[1,2,3,'k'=>2]));
t(function(){$f=a1(...);return $f(...[1,'k'=>2]);});
t(function(){$f=fn(...$r)=>[func_num_args(),func_get_args()];return $f(...[1,'k'=>2]);});
t(function(){$f=static function($a=0,...$r){return [func_num_args(),func_get_args()];};return [$f(...['k'=>2]),$f(...[1,2,'k'=>2])];});
