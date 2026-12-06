<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function j($x){return json_encode($x);}
function tr($e){$o=[];foreach($e->getTrace() as $f){if($f['function']==='c'||$f['function']==='t'||$f['function']==='tb'||str_contains($f['function'],'{closure'))break;$o[]=($f['class']??'').($f['type']??'').$f['function'].'@'.($f['line']??'-').'('.j(array_values($f['args']??[])).')';}return get_class($e).':'.$e->getMessage().'@'.$e->getLine().' '.implode(' ',$o);}
function bt(){$o=[];foreach(array_slice(debug_backtrace(),1) as $f){if($f['function']==='t'||str_contains($f['function'],'{closure'))break;$o[]=$f['function'].'('.j(array_values($f['args']??[])).')';}return implode(' ',$o);}
function c($f){try{return $f();}catch(\Throwable $e){return tr($e);}}
function g1($a,...$r){yield bt().j(func_get_args()).func_num_args();}
function g2(...$r){$x=yield bt();yield j(func_get_args());}
function g3(int $a,int ...$r){yield j([$a,$r]);}
function g4($a=1,...$r){yield from g2(...$r);}
class G{function m($a,...$r){yield bt().j($r);} static function s(...$r){yield j(func_get_args()).func_num_args().bt();}}
function it($g){$o=[];foreach($g as $k=>$v){$o[]=$v;}return j($o);}
t(fn()=>c(fn()=>it(g1())));
t(fn()=>c(fn()=>it(g1(1))));
t(fn()=>c(fn()=>it(g1(1,2))));
t(fn()=>c(fn()=>it(g1(1,k:2))));
t(fn()=>c(fn()=>it(g1(k:2))));
t(fn()=>c(fn()=>it(g1(a:1,k:2))));
t(fn()=>c(fn()=>it(g2())));
t(fn()=>c(fn()=>it(g2(1,2))));
t(fn()=>c(fn()=>it(g2(k:1))));
t(fn()=>c(fn()=>it(g2(1,k:2))));
t(fn()=>c(fn()=>it(g3(k:'x'))));
t(fn()=>c(fn()=>it(g3(1,k:'x'))));
t(fn()=>c(fn()=>it(g3(1,k:'5'))));
t(fn()=>c(fn()=>it(g3(k:5))));
t(fn()=>c(fn()=>it(g4())));
t(fn()=>c(fn()=>it(g4(1,2,3))));
t(fn()=>c(fn()=>it(g4(k:1))));
t(fn()=>c(fn()=>it(g4(1,k:2,m:3))));
t(fn()=>c(fn()=>it((new G)->m())));
t(fn()=>c(fn()=>it((new G)->m(1,k:2))));
t(fn()=>c(fn()=>it((new G)->m(k:2))));
t(fn()=>c(fn()=>it(G::s())));
t(fn()=>c(fn()=>it(G::s(1,k:2))));
t(fn()=>c(fn()=>it(G::s(k:2))));
t(fn()=>c(fn()=>it(call_user_func_array('g1',['k'=>1]))));
t(fn()=>c(fn()=>it(call_user_func_array('g1',[1,'k'=>1]))));
t(fn()=>c(fn()=>it(call_user_func_array('g2',['k'=>1]))));
t(fn()=>c(fn()=>it(call_user_func_array('g3',['k'=>'x']))));
t(fn()=>c(fn()=>it(call_user_func_array('G::s',[1,'k'=>2]))));
t(fn()=>c(fn()=>iterator_to_array(g2(k:1))[0]));
t(fn()=>c(fn()=>g1(k:1)->current()));
t(fn()=>c(fn()=>g2(1,k:1)->send(5)));
t(fn()=>c(fn()=>it(g1(...['k'=>1]))));
t(fn()=>c(fn()=>it(g2(...[1,'k'=>1]))));
