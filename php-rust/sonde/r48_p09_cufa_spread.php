<?php
function t($n,$f){ echo "\n#$n "; try { $r=$f(); if($r instanceof Generator){ $r=iterator_to_array($r,false); } echo '|',is_object($r)?get_class($r):json_encode($r); } catch(Throwable $e){ echo '|',get_class($e),':',$e->getMessage(),'@',$e->getLine(); } echo ' ;'; }

set_error_handler(function($no,$s){ echo "[E$no:$s]"; return true; });
function a3($a,$b=2,...$r){ return [$a,$b,$r,func_num_args()]; }
function br(&$x,$y=1){ $x.='!'; return $x; }
function ti(int $a, int ...$r){ return [$a,$r]; }
class CS { function m($a,$b=2){ return [$a,$b]; } static function s($a,$b=2){ return [$a,$b]; } function __invoke($a,$b=2){ return ['inv',$a,$b]; } function __call($n,$a){ return [$n,$a]; } private function pm($a){ return 'pm'.$a; } function cl(){ return $this->pm(...); } }
enum Z: int { case A=1; case B=2; static function mk($v, $d=0){ return self::from($v+$d); } }
t(1,fn()=>call_user_func_array('a3',['b'=>5,'a'=>1]));
t(2,fn()=>call_user_func_array('a3',[1,'b'=>5]));
t(3,fn()=>call_user_func_array('a3',[1,2,3,'x'=>4]));
t(4,fn()=>call_user_func_array('a3',['zz'=>4]));
t(5,fn()=>a3(...[1,2],...['k'=>3]));
t(6,fn()=>a3(...['a'=>1],...['b'=>3]));
t(7,function(){ $v='v'; $r=call_user_func_array('br',[&$v]); return [$r,$v]; });
t(8,function(){ $v='v'; $r=call_user_func_array('br',['x'=>&$v]); return [$r,$v]; });
t(9,function(){ $v='v'; $r=call_user_func_array('br',['x'=>$v]); return [$r,$v]; });
t(10,fn()=>call_user_func_array('ti',['1','2']));
t(11,fn()=>call_user_func_array('ti',['a'=>'1','k'=>'x']));
t(12,fn()=>call_user_func_array([new CS,'m'],['b'=>1,'a'=>0]));
t(13,fn()=>call_user_func_array('CS::s',['b'=>1,'a'=>0]));
t(14,fn()=>call_user_func_array(new CS,['b'=>1,'a'=>0]));
t(15,fn()=>call_user_func_array([new CS,'nope'],['b'=>1,'a'=>0]));
t(16,fn()=>call_user_func_array((new CS)->cl(),['a'=>7]));
t(17,fn()=>call_user_func_array((new CS)->cl(),['q'=>7]));
t(18,fn()=>Z::from(...['value'=>2]));
t(19,fn()=>Z::tryFrom(...['value'=>9]));
t(20,fn()=>Z::from(...['v'=>2]));
t(21,fn()=>call_user_func_array([Z::class,'mk'],['d'=>1,'v'=>1]));
t(22,fn()=>array_map(Z::from(...),[1,2]));
t(23,function(){ $f=a3(...); return $f(...['r'=>1,'a'=>2]); });
t(24,function(){ $f='a3'; return $f(...[1],...['b'=>2],...['c'=>3]); });
t(25,function(){ $f='a3'; return $f(...['b'=>2],...[1]); });
t(26,function(){ $g=(function(){ yield 'a'=>1; yield 'b'=>2; })(); return a3(...$g); });
t(27,fn()=>(new CS)->m(...new ArrayIterator(['b'=>1,'a'=>2])));
t(28,fn()=>new ArrayObject(...['array'=>[1,2]]));
t(29,fn()=>(new ArrayObject([3,1]))->count());
t(30,fn()=>array_slice(array: [1,2,3], offset: 1));
t(31,fn()=>str_pad(string: 'a', length: 3, pad_string: '-'));
t(32,fn()=>usort($GLOBALS['zzz'], fn($a,$b)=>0));
t(33,function(){ $a=[3,1,2]; usort($a, fn(int $x, int $y)=>$x<=>$y); return $a; });
t(34,fn()=>array_map(fn($a,$b=5)=>$a+$b,[1,2]));
t(35,fn()=>iterator_to_array(new ArrayIterator(['a'=>1])));
echo "\n#36 end\n";
