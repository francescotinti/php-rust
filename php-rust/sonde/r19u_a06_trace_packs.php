<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function j($x){return json_encode($x);}
function tr($e){$o=[];foreach($e->getTrace() as $f){if($f['function']==='c'||$f['function']==='t'||$f['function']==='tb'||str_contains($f['function'],'{closure'))break;$o[]=($f['class']??'').($f['type']??'').$f['function'].'@'.($f['line']??'-').'('.j(array_values($f['args']??[])).')';}return get_class($e).':'.$e->getMessage().'@'.$e->getLine().' '.implode(' ',$o);}
function bt(){$o=[];foreach(array_slice(debug_backtrace(),1) as $f){if($f['function']==='t'||str_contains($f['function'],'{closure'))break;$o[]=$f['function'].'('.j(array_values($f['args']??[])).')';}return implode(' ',$o);}
function c($f){try{return $f();}catch(\Throwable $e){return tr($e);}}
function e1(...$r){throw new Exception('x');}
function e2($a,...$r){throw new Exception('x');}
function e3(&...$r){return bt();}
function e4($a=1,...$r){return bt().'|'.j(func_get_args()).func_num_args();}
function e5(int ...$r){return bt();}
class T{function __call($n,$a){return bt().'|'.j($a);} static function __callStatic($n,$a){return bt().'|'.j($a);} function m($a=1,...$r){return bt();}}
t(fn()=>c(fn()=>e1(...['5'=>1])));
t(fn()=>c(fn()=>e1(...['a'=>1,'b'=>2])));
t(fn()=>c(fn()=>e1(1,2,...['a'=>1])));
t(fn()=>c(fn()=>e1(a:1,b:[1,2])));
t(fn()=>c(fn()=>e2(1,a:null)));
t(fn()=>c(fn()=>e2(a:1,b:2)));
t(fn()=>c(fn()=>e2(b:2,a:1)));
t(fn()=>c(fn()=>e2(b:2)));
t(fn()=>c(fn()=>call_user_func_array('e1',['5'=>1,'x'=>2])));
t(fn()=>c(fn()=>call_user_func_array('e1',['x'=>2,'y'=>3])));
t(fn()=>c(fn()=>call_user_func_array('e2',['x'=>2,'a'=>3])));
t(fn()=>c(fn()=>e4()));
t(fn()=>c(fn()=>e4(k:1)));
t(fn()=>c(fn()=>e4(1,k:1)));
t(fn()=>c(fn()=>e4(1,2,k:1)));
t(fn()=>c(fn()=>e4(a:5,k:1,m:2)));
t(fn()=>c(fn()=>e4(...[1,2,'k'=>3])));
t(fn()=>c(fn()=>e4(...['k'=>3])));
t(fn()=>c(fn()=>e5(k:'5')));
t(fn()=>c(fn()=>e5(1,k:'5',m:6.0)));
t(fn()=>c(fn()=>(new T)->m(k:1)));
t(fn()=>c(fn()=>(new T)->m(1,2,k:1)));
t(fn()=>c(fn()=>(new T)->zz(1,k:2)));
t(fn()=>c(fn()=>(new T)->zz(k:2)));
t(fn()=>c(fn()=>T::zz(1,k:2)));
t(fn()=>c(fn()=>T::zz(k:2,m:3)));
t(fn()=>c(fn()=>call_user_func_array([new T,'zz'],['k'=>2])));
t(fn()=>c(fn()=>call_user_func_array([new T,'m'],['k'=>2])));
t(fn()=>c(fn()=>call_user_func_array('T::zz',[1,'k'=>2])));
t(fn()=>c(fn()=>(function(...$r){return bt().j(func_get_args());})(1,2)));
t(fn()=>c(fn()=>array_map(fn(...$r)=>j(func_get_args()).func_num_args(),[1],[2])[0]));
t(function(){$v=1;$w=2;return e3($v,$w);});
t(function(){$v=1;return e3(k:$v);});
t(function(){$v=1;return call_user_func_array('e3',['k'=>&$v]);});
t(function(){$v=1;$w=2;return call_user_func_array('e3',[&$v,'k'=>&$w]);});

