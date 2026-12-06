<?php function t($f){static $n=0;$n++;try{echo "#$n ",json_encode($f()),"\n";}catch(Throwable $e){echo "#$n ",get_class($e),":",$e->getMessage()," | ",json_encode(array_map(fn($fr)=>[$fr['function'],$fr['args']??'-'],array_slice($e->getTrace(),0,2))),"\n";}}
function bt(){return array_map(fn($fr)=>[$fr['function'],$fr['args']??'-'],array_slice(debug_backtrace(),0,3));}
function d1($a,$b=2,$c=3){return bt();}
function d2($a=1,...$r){return bt();}
function d3($a,$b){throw new Exception('x');}
function g1($a,$b=5){yield bt();}
class Q{function __construct(public $a=1,public $b=2){throw new Exception('c');} static function s($a,$b=[1]){return bt();} function m($a=null,$b=null){return bt();}}
t(fn()=>d1(1));
t(fn()=>d1(1,c:9));
t(fn()=>d1(c:9,a:1));
t(fn()=>d2());
t(fn()=>d2(r:5));
t(fn()=>d2(1,2,x:3));
t(fn()=>d3(b:2,a:1));
t(fn()=>d3(1));
t(fn()=>d3(b:2));
t(fn()=>iterator_to_array(g1(1)));
t(fn()=>iterator_to_array(g1(b:1,a:2)));
t(fn()=>new Q(b:5));
t(fn()=>Q::s(1));
t(fn()=>Q::s(b:2,a:1));
t(fn()=>(new ReflectionMethod('Q','m'))->invoke(new class extends Q{function __construct(){}}));
t(fn()=>call_user_func_array('d1',['c'=>1,'a'=>2]));
t(fn()=>call_user_func_array('d3',['b'=>1]));
t(function(){$f='d1';return $f(...['c'=>1,'a'=>2]);});
function fa($a,$b=2){return func_get_args();}
function fb($a=1,$b=2,$c=3){return [func_num_args(),func_get_args(),bt()[1]];}
t(fn()=>fa(b:3,a:1));
t(fn()=>fb(c:3));
t(fn()=>fb(b:3));