<?php
function t($n,$f){ echo "#$n "; try { $r=$f(); echo is_scalar($r)||$r===null?var_export($r,true):json_encode($r); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),'@',$e->getLine(); } echo "\n"; }

function f($a,$b,$c=3){ return [$a,$b,$c,func_num_args()]; }
function gg($a,$b){ yield $a; yield $b; }
function tf(int $a, string $b, ...$r){ return [$a,$b,$r]; }
class C { function __construct(public $a, public $b=2, public $c=3){} function m($x,$y){ return [$x,$y]; } static function s($x,$y=5){ return [$x,$y]; }
  function __call($n,$a){ return [$n,$a]; } static function __callStatic($n,$a){ return ['st',$n,$a]; } function gm($a,$b){ yield $a=>$b; } }
#[\Deprecated("old")] function dep($a,$b){ return $a+$b; }
set_error_handler(function($no,$s,$f,$l){ echo "[E$no:$s@$l]"; return true; });
t(1,fn()=>f(b:2));
t(2,fn()=>f(1));
t(3,fn()=>f(c:5,a:1));
t(4,fn()=>iterator_to_array(gg(1)));
t(5,fn()=>iterator_to_array(gg(b:1)));
t(6,function(){ $g=gg(1); return 'made'; });
t(7,function(){ foreach(gg(b:2) as $v){ echo $v; } });
t(8,fn()=>tf(b:'x'));
t(9,fn()=>tf('zz', b:'x'));
t(10,fn()=>tf(1, r:5, b:'q'));
t(11,fn()=>get_object_vars(new C(c:9)));
t(12,fn()=>get_object_vars(new C(b:9,a:1)));
t(13,fn()=>(new C(1))->m(y:2));
t(14,fn()=>C::s(y:2));
t(15,fn()=>(new C(1))->zz(y:2));
t(16,fn()=>C::zz(y:2, x:1));
t(17,fn()=>iterator_to_array((new C(1))->gm(b:2)));
t(18,fn()=>call_user_func_array('f', ['b'=>2]));
t(19,fn()=>call_user_func_array('f', ['c'=>2,'a'=>1]));
t(20,fn()=>call_user_func_array([new C(1),'m'], ['y'=>2]));
t(21,fn()=>call_user_func_array('gg', ['b'=>2])->current());
t(22,fn()=>dep(b:2));
t(23,fn()=>dep(1));
t(24,fn()=>dep(1,2));
t(25,function(){ $c=f(...); return $c(...['b'=>1]); });
t(26,function(){ $c=(new C(1))->m(...); return $c(...['y'=>1]); });
t(27,function(){ $c=fn($a,$b)=>$a.$b; return $c(...['b'=>1]); });
t(28,function(){ try { f(b:new C(1)); } catch(ArgumentCountError $e){ return [$e->getLine(), count($e->getTrace()), $e->getTrace()[0]['function']]; } });
t(29,function(){ try { call_user_func_array('f',['b'=>1]); } catch(ArgumentCountError $e){ return [$e->getLine(), $e->getTrace()[0]['function']]; } });
t(30,function(){ try { foreach(gg(b:1) as $v){} } catch(ArgumentCountError $e){ return [$e->getLine(), $e->getTrace()[0]['function']]; } });
t(31,function(){ try { array_map('gg',[1]); return 'ok'; } catch(ArgumentCountError $e){ return $e->getMessage(); } });
t(32,function(){ try { iterator_to_array(array_map('gg',[1])[0]); return 'ok'; } catch(ArgumentCountError $e){ return $e->getMessage(); } });
echo "#33 end\n";
