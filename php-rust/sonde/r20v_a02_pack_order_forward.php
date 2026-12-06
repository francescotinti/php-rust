<?php
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='bt')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function bt(){return fr(debug_backtrace());}
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();if($r instanceof Generator)$r=iterator_to_array($r,false);echo "ok ",json_encode(nz($r)),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",$e->getLine()," <",fr($e->getTrace()),">\n";}}
function g(...$r){return [count($r),array_sum($r),isset($r['p']),isset($r[0]),func_num_args()];}
function g2($a=0,...$r){return [$a,count($r),isset($r['p'])];}
function gi(int ...$r){return array_sum($r);}
function m(...$r){return g(...$r);}
function mc(...$r){return call_user_func_array('g',$r);}
function md(...$r){$f='g';return $f(...$r);}
function m2(...$r){return g2(...$r);}
function mi(...$r){return gi(...$r);}
function cnt(...$r){return [count($r),$r['p']??'-',$r[0]??'-',$r[1]??'-'];}
class W{function m(...$r){return g(...$r);} static function s(...$r){return g(...$r);} function __construct(...$r){$this->v=g(...$r);} public $v; function __invoke(...$r){return g(...$r);} function __call($n,$a){return g(...$a);}}
t(fn()=>cnt(...['p'=>2],...[1,2]));
t(fn()=>m(...['p'=>2],...[1,2]));
t(fn()=>mc(...['p'=>2],...[1,2]));
t(fn()=>md(...['p'=>2],...[1,2]));
t(fn()=>m2(...['p'=>2],...[1,2]));
t(fn()=>mi(...['p'=>2],...[1,2]));
t(function(){$f='m';return $f(...['p'=>2],...[1,2]);});
t(function(){$f='mc';return $f(...['p'=>2],...[1]);});
t(function(){$f=m(...);return $f(...['p'=>2],...[1,2]);});
t(function(){$f=[new W,'m'];return $f(...['p'=>2],...[1,2]);});
t(function(){$f='W::s';return $f(...['p'=>2],...[1,2]);});
t(function(){$f=new W;return $f(...['p'=>2],...[1,2]);});
t(function(){$f=function(...$r){return g(...$r);};return $f(...['p'=>2],...[1,2]);});
t(fn()=>(new W)->m(...['p'=>2],...[1,2]));
t(fn()=>W::s(...['p'=>2],...[1,2]));
t(fn()=>(new W(...['p'=>2],...[1,2]))->v);
t(fn()=>(new W)->zz(...['p'=>2],...[1,2]));
t(fn()=>m(...['p'=>2],...[]));
t(fn()=>m(...[],...['p'=>2]));
t(fn()=>m(...[1],...['p'=>2]));
t(fn()=>m(...['p'=>2,'q'=>3],...[1]));
t(fn()=>m(...['p'=>2],...[1],...['q'=>5]));
t(fn()=>m(...['p'=>2],...[1],...[2]));
t(fn()=>m(0,...['p'=>2],...[1]));
t(fn()=>m(...new ArrayIterator(['p'=>2]),...[1,2]));
t(fn()=>m(...['p'=>2],...new ArrayIterator([1,2])));
t(function(){$a=['p'=>2];$b=[1,2];return m(...$a,...$b);});
t(function(){$a=['p'=>2];$b=[1,2];return mc(...$a,...$b);});
t(function(){$a=['p'=>2];$b=[1,2];return (new W)->m(...$a,...$b);});
t(function(){$a=['p'=>2];$b=[1,2];$r=[];foreach([1,2,3] as $i){$r[]=m(...$a,...$b)[0];}return $r;});
