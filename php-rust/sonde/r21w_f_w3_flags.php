<?php $zz=[3,1,2];
function t(callable $f){static $n=0;++$n;try{$r=$f();if(!is_array($r)||array_is_list($r)){echo "#$n ok ",is_object($r)?get_class($r):json_encode($r),"\n";}else{foreach($r as $k=>$x)echo "#$n $k ",json_encode($x),"\n";}}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#$n line ",$e->getLine(),"\n";$a=$e->getTrace()[0];echo "#$n tf ",$a['function'],"\n#$n ta ",json_encode($a['args']??null),"\n#$n tn ",count($a['args']??[]),"\n";}}
set_error_handler(function($no,$s,$f,$l){echo "[E$no $s @$l]\n";return true;});
function srt($a){$a=array_values($a);sort($a);return $a;}
function see(){ $b=debug_backtrace()[1]; return $b['args']; }
function asp($fixed,$r,$fga,$fna,$tr){return ['fixed'=>$fixed,'r'=>$r,'rs'=>srt($r),'rc'=>count($r),'rk'=>array_keys($r),'fga'=>$fga,'fna'=>$fna,'tr'=>$tr,'trs'=>srt($tr),'trn'=>count($tr)];}

function v(...$r){ $r['body']=1; return asp([],$r,func_get_args(),func_num_args(),see()); }
function w(...$r){ return asp([],$r,func_get_args(),func_num_args(),see()); }
function rec($n,...$r){ if($n>0){ return $n%2 ? rec($n-1,...$r) : rec($n-1,1,2,k:3); } $r['z']=9; return asp([$n],$r,func_get_args(),func_num_args(),see()); }
function gen(...$r){ $x=yield asp([],$r,func_get_args(),func_num_args(),see()); $r['late']=1; yield asp([],$r,func_get_args(),func_num_args(),see()); }
function thr(...$r){ $r['body']=1; throw new Exception('x'); }
function fin(...$r){ try{ return w(...$r); } finally { $r['f']=1; } }
class D{ function __destruct(){ echo "[d]\n"; } }
t(fn()=>v(a:1));
t(fn()=>v(1));
t(fn()=>v(1,a:1));
t(fn()=>v());
t(fn()=>w(a:1)+['again'=>v(5)]);
t(fn()=>rec(3,a:1));
t(fn()=>rec(2,a:1));
t(fn()=>rec(1,7,a:1));
t(fn()=>rec(0,7));
t(function(){$g=gen(a:1);$a=$g->current();$g2=gen(5);$b=$g2->current();$g->next();return ['a'=>$a,'b'=>$b,'c'=>$g->current(),'d'=>(function() use($g2){$g2->next();return $g2->current();})()];});
t(fn()=>thr(a:1));
t(fn()=>thr(1));
t(fn()=>thr(1,a:1));
t(fn()=>fin(a:1));
t(fn()=>fin(1,2));
t(fn()=>array_map('v',[1,2]));
t(fn()=>array_map(fn($x)=>w(k:$x),[1,2]));
t(fn()=>call_user_func_array('v',['a'=>1]));
t(fn()=>call_user_func_array('v',[1]));
t(fn()=>call_user_func_array('v',[1,'a'=>new D]));
t(function(){$f='v';return $f(...['a'=>1]);});
t(function(){$f='v';return $f(...[1]);});
t(fn()=>(new ReflectionFunction('v'))->invokeArgs([1]));
t(fn()=>usort($GLOBALS['zz'],fn(...$r)=>0)?['ok'=>1]:['ok'=>0]);
t(function(){ $c=function(...$r){ return fn()=>[func_get_args(),$r]; }; return ['x'=>$c(...['a'=>1])(),'y'=>$c(1)()]; });
t(function(){ $c=static fn(...$r)=>w(...$r); return $c(...['a'=>1,'b'=>2]); });
t(function(){ $o=new class{ function __call($n,$a){ return w(...$a); } static function __callStatic($n,$a){ return v(...$a); } }; return ['i'=>$o->q(a:1,b:2)]; });
t(function(){ $x=w(a:1); $y=w(1,2,3); $z=v(); return ['x'=>$x['trn'],'y'=>$y['trn'],'z'=>$z['fga'],'zr'=>$z['r']]; });
