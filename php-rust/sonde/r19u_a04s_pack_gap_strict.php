<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function j($x){return json_encode($x);}
function tr($e){$o=[];foreach($e->getTrace() as $f){if($f['function']==='c'||$f['function']==='t'||$f['function']==='tb'||str_contains($f['function'],'{closure'))break;$o[]=($f['class']??'').($f['type']??'').$f['function'].'@'.($f['line']??'-').'('.j(array_values($f['args']??[])).')';}return get_class($e).':'.$e->getMessage().'@'.$e->getLine().' '.implode(' ',$o);}
function bt(){$o=[];foreach(array_slice(debug_backtrace(),1) as $f){if($f['function']==='t'||str_contains($f['function'],'{closure'))break;$o[]=$f['function'].'('.j(array_values($f['args']??[])).')';}return implode(' ',$o);}
function c($f){try{return $f();}catch(\Throwable $e){return tr($e);}}
function p1(int $a,int ...$r){return j([$a,$r]);}
function p2(int $a,$b,int ...$r){return j([$a,$b,$r]);}
function p3($a=1,int ...$r){return j([$a,$r]);}
function p4($a=1,$b,int ...$r){return j([$a,$b,$r]);}
function p5(int $a,int $b=2,int ...$r){return j([$a,$b,$r]);}
function p6(int $a,int ...$r){yield j([$a,$r]);}
function p7($a=1,int ...$r){yield j([$a,$r]);}
function p8(string $a,$b,string ...$r){return j([$a,$b,$r]);}
class Q{function m(int $a,$b,int ...$r){return j([$a,$b,$r]);} static function s(int $a,int ...$r){return j([$a,$r]);} function __construct(int $a,int ...$r){$this->v=j([$a,$r]);} public $v; function __invoke($a,int ...$r){return j([$a,$r]);}}
t(fn()=>c(fn()=>p1(k:'x')));
t(fn()=>c(fn()=>p1(k:5)));
t(fn()=>c(fn()=>p1(k:1.5)));
t(fn()=>c(fn()=>p2(1,k:'x')));
t(fn()=>c(fn()=>p2(a:1,k:'x')));
t(fn()=>c(fn()=>p2(b:1,k:'x')));
t(fn()=>c(fn()=>p2(b:1,k:5)));
t(fn()=>c(fn()=>p2('z',k:'x')));
t(fn()=>c(fn()=>p2(a:'z',k:'x')));
t(fn()=>c(fn()=>p3(k:'x')));
t(fn()=>c(fn()=>p3(k:5)));
t(fn()=>c(fn()=>p3(k:1.5)));
t(fn()=>c(fn()=>p4(b:1,k:'x')));
t(fn()=>c(fn()=>p4(a:1,k:'x')));
t(fn()=>c(fn()=>p4(k:'x')));
t(fn()=>c(fn()=>p5(k:'x')));
t(fn()=>c(fn()=>p5(b:'q',k:'x')));
t(fn()=>c(fn()=>p5(b:1,k:'x')));
t(fn()=>c(fn()=>p5(1,k:'x')));
t(fn()=>c(fn()=>p6(k:'x')->current()));
t(fn()=>c(fn()=>p6(1,k:'x')->current()));
t(fn()=>c(fn()=>p7(k:'x')->current()));
t(fn()=>c(fn()=>p8(k:[])));
t(fn()=>c(fn()=>p8(a:[],k:[])));
t(fn()=>c(fn()=>p8(b:1,k:[])));
t(fn()=>c(fn()=>(new Q)->m(1,k:'x')));
t(fn()=>c(fn()=>(new Q)->m(b:1,k:'x')));
t(fn()=>c(fn()=>Q::s(k:'x')));
t(fn()=>c(fn()=>Q::s(k:5)));
t(fn()=>c(fn()=>(new Q(k:'x'))->v));
t(fn()=>c(fn()=>(new Q(1,k:'x'))->v));
t(fn()=>c(fn()=>call_user_func_array('p1',['k'=>'x'])));
t(fn()=>c(fn()=>call_user_func_array('p2',[1,'k'=>'x'])));
t(fn()=>c(fn()=>call_user_func_array('p2',['b'=>1,'k'=>'x'])));
t(fn()=>c(fn()=>call_user_func_array('p3',['k'=>'x'])));
t(fn()=>c(fn()=>call_user_func_array(new Q(1),['k'=>'x'])));
t(fn()=>c(fn()=>call_user_func_array([new Q(1),'m'],['b'=>2,'k'=>'x'])));
t(fn()=>c(fn()=>call_user_func_array('Q::s',['k'=>'x'])));
t(fn()=>c(fn()=>p1(...['k'=>'x'])));
t(fn()=>c(fn()=>p2(...[1,'k'=>'x'])));
t(fn()=>c(fn()=>Q::s(...['k'=>'x'])));
t(fn()=>c(fn()=>(new Q(...['k'=>'x']))->v));

