<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function j($x){return json_encode($x);}
function tr($e){$o=[];foreach($e->getTrace() as $f){if($f['function']==='c'||$f['function']==='t'||$f['function']==='tb'||str_contains($f['function'],'{closure'))break;$o[]=($f['class']??'').($f['type']??'').$f['function'].'@'.($f['line']??'-').'('.j(array_values($f['args']??[])).')';}return get_class($e).':'.$e->getMessage().'@'.$e->getLine().' '.implode(' ',$o);}
function bt(){$o=[];foreach(array_slice(debug_backtrace(),1) as $f){if($f['function']==='t'||str_contains($f['function'],'{closure'))break;$o[]=$f['function'].'('.j(array_values($f['args']??[])).')';}return implode(' ',$o);}
function c($f){try{return $f();}catch(\Throwable $e){return tr($e);}}
set_error_handler(function($n,$s,$f,$l){echo "[H:$n:$s@$l]";return true;});
#[\Deprecated("old")] function d1(int $a,int ...$r){return j([$a,$r]);}
#[\Deprecated] function d2($a=1,int ...$r){return j([$a,$r]).bt();}
#[\Deprecated] function d3(int $a,$b,int ...$r){yield j([$a,$b,$r]);}
function d4(int $a,int ...$r){return j([$a,$r]);}
function d5(int ...$r){return j($r).j(func_get_args()).func_num_args();}
class DD{#[\Deprecated] function m($a,int ...$r){return j([$a,$r]);} #[\Deprecated] static function s(int ...$r){return j($r).bt();}}
t(fn()=>c(fn()=>d1(k:'x')));
t(fn()=>c(fn()=>d1(k:1.5)));
t(fn()=>c(fn()=>d1(1,k:1.5)));
t(fn()=>c(fn()=>d1(1,2.5)));
t(fn()=>c(fn()=>d1('q',k:'x')));
t(fn()=>c(fn()=>d2(k:'x')));
t(fn()=>c(fn()=>d2(k:1.5)));
t(fn()=>c(fn()=>d2(k:'7')));
t(fn()=>c(fn()=>d2(1,2,k:3)));
t(fn()=>c(fn()=>d3(k:'x')->current()));
t(fn()=>c(fn()=>d3(1,k:'x')->current()));
t(fn()=>c(fn()=>d3(1,2,k:1.5)->current()));
t(fn()=>c(fn()=>d3(b:1,k:1.5)->current()));
t(fn()=>c(fn()=>d4(k:1.5)));
t(fn()=>c(fn()=>d4(1,k:1.5,m:'x')));
t(fn()=>c(fn()=>d5(1.5)));
t(fn()=>c(fn()=>d5(k:1.5)));
t(fn()=>c(fn()=>d5(1,k:'2',m:3.0)));
t(fn()=>c(fn()=>(new DD)->m(k:1.5)));
t(fn()=>c(fn()=>(new DD)->m(1,k:1.5)));
t(fn()=>c(fn()=>DD::s(k:1.5)));
t(fn()=>c(fn()=>DD::s(1,k:'x')));
t(fn()=>c(fn()=>call_user_func_array('d1',['k'=>1.5])));
t(fn()=>c(fn()=>call_user_func_array('d1',[1,'k'=>1.5])));
t(fn()=>c(fn()=>call_user_func_array('d2',['k'=>'x'])));
t(fn()=>c(fn()=>call_user_func_array('d4',['k'=>1.5])));
t(fn()=>c(fn()=>call_user_func_array('d5',['k'=>1.5,'m'=>'x'])));
t(fn()=>c(fn()=>call_user_func_array([new DD,'m'],['k'=>1.5])));
t(fn()=>c(fn()=>call_user_func_array('DD::s',['k'=>1.5])));
t(fn()=>c(fn()=>array_map('d5',[1.5],['2'])[0]));
t(fn()=>c(fn()=>d4(...['k'=>1.5])));
t(fn()=>c(fn()=>d4(...[1,'k'=>1.5])));
