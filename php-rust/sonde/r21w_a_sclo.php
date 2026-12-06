<?php
function t(callable $f){static $n=0;++$n;try{$r=$f();if(!is_array($r)||array_is_list($r)){echo "#$n ok ",is_object($r)?get_class($r):json_encode($r),"\n";}else{foreach($r as $k=>$x)echo "#$n $k ",json_encode($x),"\n";}}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#$n line ",$e->getLine(),"\n";$a=$e->getTrace()[0];echo "#$n tf ",$a['function'],"\n#$n ta ",json_encode($a['args']??null),"\n#$n tn ",count($a['args']??[]),"\n";}}
set_error_handler(function($no,$s,$f,$l){echo "[E$no $s @$l]\n";return true;});
function srt($a){$a=array_values($a);sort($a);return $a;}
function see(){ $b=debug_backtrace()[1]; return $b['args']; }
function asp($fixed,$r,$fga,$fna,$tr){return ['fixed'=>$fixed,'r'=>$r,'rs'=>srt($r),'rc'=>count($r),'rk'=>array_keys($r),'fga'=>$fga,'fna'=>$fna,'tr'=>$tr,'trs'=>srt($tr),'trn'=>count($tr)];}

function v(...$r){return asp([],$r,func_get_args(),func_num_args(),see());}
function v1($a,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}
function v2($a,$b=9,...$r){return asp([$a,$b],$r,func_get_args(),func_num_args(),see());}
function vi(int ...$r){return asp([],$r,func_get_args(),func_num_args(),see());}
function vi1(string $a,int ...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}
function g(...$r){yield asp([],$r,func_get_args(),func_num_args(),see());}
function gw(...$r){return iterator_to_array(g(...$r),false)[0];}
function fw(...$r){return v(...$r);}
function fw1(...$r){return v1(...$r);}
function fwc(...$r){return call_user_func_array('v2',$r);}
function fwn(...$r){return v2(...$r,...['zz'=>1]);}
function thr(...$r){throw new Exception('x');}
function thr1($a,...$r){throw new Exception('x');}
class C{ function m(...$r){return asp([],$r,func_get_args(),func_num_args(),see());} static function s($a,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}
 function __invoke($a=7,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}
 function __call($n,$a){return ['n'=>$n,'a'=>$a,'as'=>srt($a),'ac'=>count($a)];} static function __callStatic($n,$a){return ['n'=>$n,'a'=>$a,'as'=>srt($a),'ac'=>count($a)];}
 function __construct(...$r){$this->r=asp([],$r,func_get_args(),func_num_args(),see());} public $r; function fm(...$r){return $this->m(...$r);} }
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return $f(...['p'=>2],...[1,2]); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return $f(...['p'=>2,'q'=>3],...[1]); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return $f(...[5],...['p'=>2],...[1,2]); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return $f(...['p'=>2],...[1],...['q'=>4],...[7]); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return $f(...['a'=>1],...[2,3]); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return $f(...['b'=>1],...[2,3]); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return $f(...['p'=>2],...[1,2,3,4]); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return $f(...['p'=>'x'],...['y',2]); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return $f(...['p'=>2],...[1,'bad']); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return $f(...[],...['p'=>2],...[]); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return $f(...['p'=>2],...new ArrayIterator([1,2])); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return $f(...(function(){yield 'p'=>2;})(),...[1]); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return $f(1,...['p'=>2],...[3]); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return $f(...['r'=>2],...[1,2]); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return $f(...['p'=>2],...[1],...['p'=>3]); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return $f(...['p'=>2],...[1],...['a'=>3]); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return $f(...['p'=>2],...[3=>1,9=>2]); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return $f(...['p'=>'5'],...['6','7']); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return $f(...['p'=>null],...[null]); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return $f(...['5'=>1,'p'=>2],...[8]); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return $f(...['a'=>1,'p'=>2],...[8,9]); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return $f(...['b'=>1,'p'=>2],...[8,9]); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return $f(...['p'=>2]); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return $f(...[1,2,'p'=>2]); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return $f(...[1,'a'=>2]); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return $f(...['p'=>1,'q'=>2,'a'=>3]); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return $f(...[]); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return call_user_func_array($f,['p'=>2]); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return call_user_func_array($f,[1,2,'p'=>2]); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return call_user_func_array($f,[1,'a'=>2]); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return call_user_func_array($f,['p'=>1,'q'=>2,'a'=>3]); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return call_user_func_array($f,[1,2,3]); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return call_user_func_array($f,['a'=>1,'b'=>2,'c'=>3]); });
t(function(){ $f=static function(int $a=3,...$r){return asp([$a],$r,func_get_args(),func_num_args(),see());}; return call_user_func_array($f,[1,'r'=>[1]]); });
