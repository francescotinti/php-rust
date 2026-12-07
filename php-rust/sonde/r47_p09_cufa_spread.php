<?php
function t($n,$f){ echo "#$n "; try { $r=$f(); echo is_scalar($r)||$r===null?var_export($r,true):json_encode($r); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),'@',$e->getLine(); } echo "\n"; }

set_error_handler(function($no,$s,$f,$l){ echo "[E$no:$s]"; return true; });
function r(&$a,$b=2){ $a.='!'; return [$a,$b]; } function v($a,...$r){ return [$a,$r,func_get_args()]; } function tv(int ...$r){ return $r; }
class M { function m($a,$b=0){ return [$a,$b]; } static function s($a,$b=0){ return ['s',$a,$b]; } function __invoke($a,$b=0){ return ['i',$a,$b]; } function __call($n,$a){ return [$n,$a]; } }
t(1,function(){ $x='x'; $a=[&$x]; call_user_func_array('r',$a); return $x; });
t(2,function(){ $x='x'; call_user_func_array('r',['a'=>&$x]); return $x; });
t(3,function(){ $x='x'; call_user_func_array('r',['a'=>$x]); return $x; });
t(4,fn()=>call_user_func_array('v',[1,'k'=>2,'j'=>3]));
t(5,fn()=>call_user_func_array('v',['r'=>1,'a'=>2]));
t(6,fn()=>call_user_func_array('v',['a'=>1,2]));
t(7,fn()=>call_user_func_array('tv',['x'=>'5','y'=>'z']));
t(8,fn()=>call_user_func_array([new M,'m'],['b'=>1,'a'=>2]));
t(9,fn()=>call_user_func_array('M::s',['b'=>1,'a'=>2]));
t(10,fn()=>call_user_func_array(new M,['b'=>1,'a'=>2]));
t(11,fn()=>call_user_func_array([new M,'q'],['b'=>1,'a'=>2]));
t(12,fn()=>call_user_func_array('M::s',['b'=>1]));
t(13,fn()=>call_user_func_array('M::s',['a'=>1,'a2'=>2]));
t(14,function(){ $f='v'; return $f(...['a'=>1], ...['z'=>2]); });
t(15,function(){ $f='v'; return $f(...[1,2], ...['z'=>2]); });
t(16,function(){ $f='v'; return $f(...['z'=>2], ...[1]); });
t(17,function(){ $f=[new M,'m']; return $f(...['b'=>5,'a'=>6]); });
t(18,function(){ $o=new M; return $o->m(...['b'=>5], a: 1); });
t(19,function(){ $o=new M; return $o->m(...['b'=>5,'b2'=>1]); });
t(20,function(){ return M::s(...['a'=>1,2]); });
t(21,function(){ return (new M)->m(...new ArrayIterator(['b'=>1,'a'=>2])); });
t(22,function(){ $g=(function(){ yield 'a'=>1; yield 'b'=>2; })(); return M::s(...$g); });
t(23,fn()=>call_user_func_array('str_replace',['subject'=>'aXb','search'=>'X','replace'=>'-']));
t(24,fn()=>call_user_func_array('in_array',['haystack'=>[1,2],'needle'=>2]));
t(25,fn()=>array_map(fn($a,$b=9)=>$a.$b,[1,2]));
t(26,function(){ $a=[3,1,2]; usort($a, fn($x,$y)=>$x<=>$y); return $a; });
t(27,fn()=>new ArrayObject(...['array'=>[1,2]])->count());
echo "#29 end\n";
