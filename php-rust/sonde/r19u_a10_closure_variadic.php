<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function j($x){return json_encode($x);}
function tr($e){$o=[];foreach($e->getTrace() as $f){if($f['function']==='c'||$f['function']==='t'||$f['function']==='tb'||str_contains($f['function'],'{closure'))break;$o[]=($f['class']??'').($f['type']??'').$f['function'].'@'.($f['line']??'-').'('.j(array_values($f['args']??[])).')';}return get_class($e).':'.$e->getMessage().'@'.$e->getLine().' '.implode(' ',$o);}
function bt(){$o=[];foreach(array_slice(debug_backtrace(),1) as $f){if($f['function']==='t'||str_contains($f['function'],'{closure'))break;$o[]=$f['function'].'('.j(array_values($f['args']??[])).')';}return implode(' ',$o);}
function c($f){try{return $f();}catch(\Throwable $e){return tr($e);}}
class CI{public $p=3;function __invoke($a=1,...$r){return bt().j(func_get_args()).func_num_args();} function mk(){return function(...$r){return $this->p.bt().j(func_get_args());};} function m(...$r){return bt().j(func_get_args()).func_num_args();} static function s($a,...$r){return bt().j(func_get_args()).func_num_args();}}
function h(...$r){return bt().j(func_get_args()).func_num_args();}
function h2($a,$b=2,...$r){return bt().j(func_get_args()).func_num_args();}
t(fn()=>c(fn()=>call_user_func_array(new CI,[])));
t(fn()=>c(fn()=>call_user_func_array(new CI,['k'=>1])));
t(fn()=>c(fn()=>call_user_func_array(new CI,[1,2,'k'=>1])));
t(fn()=>c(fn()=>call_user_func_array((new CI)->mk(),['k'=>1])));
t(fn()=>c(fn()=>call_user_func_array((new CI)->mk(),[1,'k'=>1])));
t(fn()=>c(fn()=>call_user_func_array(h(...),['k'=>1])));
t(fn()=>c(fn()=>call_user_func_array(h(...),[1,'k'=>1])));
t(fn()=>c(fn()=>call_user_func_array((new CI)->m(...),['k'=>1])));
t(fn()=>c(fn()=>call_user_func_array(CI::s(...),['k'=>1])));
t(fn()=>c(fn()=>call_user_func_array(CI::s(...),[1,'k'=>1])));
t(fn()=>c(fn()=>call_user_func_array('CI::s',['a'=>1,'k'=>1])));
t(fn()=>c(fn()=>call_user_func_array([new CI,'m'],[1,2,'k'=>1])));
t(fn()=>c(fn()=>call_user_func_array(Closure::fromCallable('h'),['k'=>1,'m'=>2])));
t(fn()=>c(fn()=>call_user_func_array(static fn(...$r)=>j(func_get_args()).func_num_args(),['k'=>1])));
t(fn()=>c(fn()=>call_user_func_array(fn($a,...$r)=>j(func_get_args()).func_num_args(),['k'=>1])));
t(fn()=>c(fn()=>call_user_func_array(fn($a=1,...$r)=>j(func_get_args()).func_num_args().j($r),[5,6,'k'=>1])));
t(fn()=>c(fn()=>(new CI)->m(k:1)));
t(fn()=>c(fn()=>(new CI)->m(1,k:1)));
t(fn()=>c(fn()=>CI::s(1,k:1)));
t(fn()=>c(fn()=>CI::s(k:1)));
t(fn()=>c(fn()=>CI::s(a:1)));
t(fn()=>c(fn()=>h2(1,k:1)));
t(fn()=>c(fn()=>h2(b:1,k:1)));
t(fn()=>c(fn()=>h2(1,2,3,k:1)));
t(fn()=>c(fn()=>h2(a:1,k:1,m:2)));
t(fn()=>c(fn()=>h2(...[1,2,3,'k'=>4])));
t(fn()=>c(fn()=>h2(...['a'=>1,'k'=>4])));
t(fn()=>c(fn()=>call_user_func_array('h2',['b'=>1,'k'=>4])));
t(fn()=>c(fn()=>call_user_func_array('h2',[1,'k'=>4,'b'=>5])));
t(fn()=>c(fn()=>array_map('h',[1,2])[1]));
