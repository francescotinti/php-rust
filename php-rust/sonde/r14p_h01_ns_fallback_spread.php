<?php
namespace { function t(callable $f){static $n=0;$n++;echo "#$n ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;$n++;try{$r=$f();echo "#$n ok ",json_encode($r),"\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}L ",$e->getLine(),"\n#{$n}F ",basename($e->getFile()),"\n#{$n}T ",count($e->getTrace()),"\n#{$n}s ",str_replace("\n"," | ",preg_replace('~/\S*/~','',$e->getTraceAsString())),"\n";}}

function gf($a=1,$b=2,$c=3){return [$a,$b,$c,func_num_args()];}
function gh($a,$b,$c=3){return [$a,$b,$c];}
function gr(&$a,$b=2){$a.="!";return [$a,$b];}
function gv($a,...$r){return [$a,$r];}
function gg($a,$b){yield $a;yield $b;}
function gt(int $a,float|string $b="b"){return [$a,$b];}
#[\Deprecated("dd")] function gd($a=1,$b=2){return [$a,$b];}
}
namespace N {
function own($a=1,$b=2){return ['own',$a,$b];}
function it(){yield 'b'=>7;yield 'a'=>8;}
t(fn()=>gf(...['c'=>9]));
t(fn()=>gf(...[1,2],...['c'=>9]));
t(fn()=>gf(...['c'=>9],...[5]));
t(fn()=>gf(...it()));
t(fn()=>gf(...new \ArrayIterator(['b'=>4])));
t(fn()=>gf(...[]));
t(fn()=>gf(...[1,2,3,4]));
t(fn()=>gf(...['zz'=>1]));
t(fn()=>gf(...['a'=>1,'a2'=>2]));
t(fn()=>gf(1,...['a'=>2]));
tl(fn()=>gh(...['c'=>9,'a'=>1]));
tl(fn()=>gh(...['a'=>1]));
tl(fn()=>gh(...[1]));
tl(fn()=>gh(...[]));
t(function(){$x="s";$r=gr(...[&$x]);return [$r,$x];});
t(function(){$x="s";$a=['a'=>&$x];$r=@gr(...$a);return [$r,$x];});
t(fn()=>gv(...['x'=>1,'a'=>2]));
t(fn()=>gv(...[1,2],...['x'=>3]));
tl(fn()=>gv(...['x'=>1]));
tl(fn()=>iterator_to_array(gg(...['b'=>1,'a'=>2])));
tl(fn()=>gg(...['b'=>1]));
tl(fn()=>gg(...[1]));
t(fn()=>gt(...['b'=>5,'a'=>"7"]));
tl(fn()=>gt(...['b'=>5]));
tl(fn()=>gt(...['b'=>[],'a'=>"x"]));
t(function(){set_error_handler(function($n,$s){echo "[$s]";});$r=gd(...['b'=>5]);restore_error_handler();return $r;});
t(fn()=>own(...['b'=>5]));
t(fn()=>strtoupper(...['string'=>'abc']));
t(fn()=>str_replace(...['subject'=>'abc','search'=>'a','replace'=>'z']));
t(fn()=>str_replace(...it()));
t(fn()=>in_array(...['haystack'=>[1],'needle'=>1]));
t(fn()=>array_merge(...[[1],[2]]));
t(fn()=>array_merge(...['x'=>[1],'y'=>[2]]));
t(fn()=>max(...[1,5,3]));
t(fn()=>implode(...[',',[1,2]]));
t(fn()=>implode(...['array'=>[1,2],'separator'=>'-']));
t(fn()=>sprintf(...['%s-%s','a','b']));
t(fn()=>count(...['value'=>[1,2]]));
t(fn()=>strlen(...['nope'=>'abc']));
t(fn()=>strlen(...[]));
t(fn()=>intdiv(...['num2'=>2,'num1'=>9]));
t(fn()=>nope_fn(...['a'=>1]));
t(function(){$f=new \Fiber('gh');try{$f->start(...['c'=>1,'a'=>2]);}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}return 'ok';});
t(function(){$f=new \Fiber('gf');$f->start(...['c'=>1,'a'=>2]);return $f->getReturn();});
t(function(){$f=new \Fiber('gf');$f->start(1,2);return $f->getReturn();});
}
