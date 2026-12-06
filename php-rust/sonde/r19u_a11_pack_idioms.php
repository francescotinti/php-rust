<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function j($x){return json_encode($x);}
function tr($e){$o=[];foreach($e->getTrace() as $f){if($f['function']==='c'||$f['function']==='t'||$f['function']==='tb'||str_contains($f['function'],'{closure'))break;$o[]=($f['class']??'').($f['type']??'').$f['function'].'@'.($f['line']??'-').'('.j(array_values($f['args']??[])).')';}return get_class($e).':'.$e->getMessage().'@'.$e->getLine().' '.implode(' ',$o);}
function bt(){$o=[];foreach(array_slice(debug_backtrace(),1) as $f){if($f['function']==='t'||str_contains($f['function'],'{closure'))break;$o[]=$f['function'].'('.j(array_values($f['args']??[])).')';}return implode(' ',$o);}
function c($f){try{return $f();}catch(\Throwable $e){return tr($e);}}
function i1(...$args){$args=array_merge(['x'=>1],$args);throw new Exception('e');}
function i2($fmt,...$args){$args+=['pad'=>0];return bt();}
function i3(...$o){$o=['a'=>1]+$o;return count(debug_backtrace()[0]['args']);}
function i4(...$o){$o=array_combine(['p','q'],[1,2]);return bt();}
function i5(...$o){extract(['o'=>['z'=>9]]);return bt();}
function i6(...$o){$o=compact('o');return bt();}
function i7(...$o){$o=(array)(object)['w'=>1];return bt();}
function i8(...$o){$f=function()use(&$o){$o=['c'=>1];};$f();return bt();}
function i9(...$o){$o['k']??='d';return bt();}
function ia(...$o){$o=[1,2];return bt();}
function ib(...$o){$o=[5=>1,'s'=>2];return bt().j(func_get_args()).func_num_args();}
function ic($a,...$o){$o=['s'=>$a];return i1();}
class IK{function __call($n,$a){$a['k']=1;return bt();} function v(...$o){$o=['s'=>1];throw new Exception('m');}}
t(fn()=>c(fn()=>i1()));
t(fn()=>c(fn()=>i1(1)));
t(fn()=>c(fn()=>i2('f')));
t(fn()=>c(fn()=>i2('f',1)));
t(fn()=>c(fn()=>i3()));
t(fn()=>c(fn()=>i3(1)));
t(fn()=>c(fn()=>i4()));
t(fn()=>c(fn()=>i5()));
t(fn()=>c(fn()=>i6()));
t(fn()=>c(fn()=>i7()));
t(fn()=>c(fn()=>i8()));
t(fn()=>c(fn()=>i9()));
t(fn()=>c(fn()=>i9(k:1)));
t(fn()=>c(fn()=>ia()));
t(fn()=>c(fn()=>ib()));
t(fn()=>c(fn()=>ib(1)));
t(fn()=>c(fn()=>ic(1)));
t(fn()=>c(fn()=>(new IK)->zz()));
t(fn()=>c(fn()=>(new IK)->v()));
t(fn()=>c(fn()=>(new IK)->v(1)));
t(fn()=>c(fn()=>call_user_func_array('i1',[])));
t(fn()=>c(fn()=>call_user_func_array('i2',['f'])));
t(fn()=>c(fn()=>call_user_func_array([new IK,'v'],[])));
t(fn()=>c(fn()=>array_map('i3',[])===[]));
t(fn()=>c(fn()=>i3(...[])));
t(fn()=>c(fn()=>i2(...['f'])));
t(fn()=>c(fn()=>i2(fmt:'f')));
