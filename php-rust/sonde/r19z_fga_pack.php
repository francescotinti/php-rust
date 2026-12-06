<?php set_error_handler(function($n,$s){echo "[$s]";return true;});
function t($f){static $n=0;$n++;try{echo "#$n ",json_encode($f()),"\n";}catch(Throwable $e){echo "#$n ",get_class($e),": ",preg_replace('/ in .*? on line \d+/','',$e->getMessage())," | ",json_encode($e->getTrace()[0]['args']??'-'),"\n";}}
function a1(...$r){return [func_num_args(),func_get_args()];}
function a2($a,...$r){return [func_num_args(),func_get_args()];}
function a3($a=1,$b=2,...$r){return [func_num_args(),func_get_args()];}
function a4(...$r){$o=[];for($i=0;$i<func_num_args();$i++){$o[]=func_get_arg($i);}return $o;}
function a5(...$r){return func_get_arg(func_num_args());}
function a6(...$r){return func_get_arg(0);}
class V{function m(...$r){return func_get_args();} static function s($a,...$r){return func_get_args();} function __call($n,$x){return [$n,$x];}}
t(fn()=>a1()); t(fn()=>a1(1)); t(fn()=>a1(k:1)); t(fn()=>a1(1,2,k:3)); t(fn()=>a1(...[1,'k'=>2])); t(fn()=>a1(...['5'=>1]));
t(fn()=>a2(1)); t(fn()=>a2(1,k:2)); t(fn()=>a2(a:1,k:2)); t(fn()=>a2(1,2,k:3)); t(fn()=>a2(k:3));
t(fn()=>a3(k:1)); t(fn()=>a3(b:5,k:1)); t(fn()=>a3(1,2,3,k:1)); t(fn()=>a3(9,k:1));
t(fn()=>a4(1,2,k:3)); t(fn()=>a4(k:3)); t(fn()=>a5(1,k:2)); t(fn()=>a5(k:2)); t(fn()=>a6(k:2)); t(fn()=>a6());
t(fn()=>(new V)->m(1,k:2)); t(fn()=>V::s(1,k:2)); t(fn()=>V::s(a:1,k:2)); t(fn()=>(new V)->zz(1,k:2));
t(fn()=>call_user_func_array('a1',[1,'k'=>2])); t(fn()=>call_user_func_array('a2',['k'=>2,'a'=>1])); t(function(){$f='a3';return $f(...['k'=>1]);});
function b1($a,int ...$r){return [$a,$r];}
function b2(int $a,$b,int ...$r){return 1;}
function b3($a,$b=2,int ...$r){return [$a,$b,$r];}
function b4($a,int &...$r){return 1;}
function b5($a,int ...$r){yield $a;}
t(fn()=>b1(z:'x')); t(fn()=>b1(1,z:'x')); t(fn()=>b1(a:1,z:'5')); t(fn()=>b2(a:'q',k:'y')); t(fn()=>b2(b:1,k:'y')); t(fn()=>b2(1,k:'y'));
t(fn()=>b3(z:'x')); t(fn()=>b3(1,z:'x')); t(fn()=>b3(b:1,z:'x')); t(function(){$v='x';return b4(z:$v);}); t(fn()=>iterator_to_array(b5(z:'x'))); t(fn()=>iterator_to_array(b5(1,z:'x')));
t(fn()=>call_user_func_array('b1',['z'=>'x'])); t(fn()=>call_user_func_array('b2',['b'=>1,'k'=>'y'])); t(function(){$f='b3';return $f(...['z'=>'x']);});