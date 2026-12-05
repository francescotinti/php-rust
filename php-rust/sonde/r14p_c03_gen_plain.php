<?php 
function t(callable $f){static $n=0;$n++;echo "#$n ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;$n++;try{$r=$f();echo "#$n ok ",json_encode($r),"\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}L ",$e->getLine(),"\n#{$n}F ",basename($e->getFile()),"\n#{$n}T ",count($e->getTrace()),"\n#{$n}s ",str_replace("\n"," | ",preg_replace('~/\S*/~','',$e->getTraceAsString())),"\n";}}

function g2($a,$b){echo "[body]";yield $a;yield $b;}
function g1d($a,$b=5){yield $a;yield $b;}
function g0($a=1,$b=2){yield $a;yield $b;}
function gt(int $a,string $b){yield $a.$b;}
function gv($a,...$r){yield $a;yield from $r;}
function gr(&$a,$b){$a++;yield $a;}
function gfin($a,$b){try{yield 1;}finally{echo "[gfin]";}}
function &gref($a,$b){static $s=1;yield $s;}
function gret($a,$b){return 5;yield;}
class K{function gm($a,$b){yield $a;} static function gs($a,$b){yield $a;} function __invoke($a,$b){yield $a;} function gd($a=1,$b=2){yield $a+$b;}
 function outer(){yield from $this->gm(1);} function getIt(){return iterator_to_array($this->gd(5));}}
class Agg implements IteratorAggregate{function getIterator():Generator{yield 1;yield 2;}}
class Agg2 implements IteratorAggregate{function getIterator($x=1):Generator{yield $x;}}
tl(fn()=>iterator_to_array(g2(1,2)));
tl(fn()=>iterator_to_array(g2(1)));
tl(fn()=>g2(1));
tl(fn()=>g2());
tl(function(){$g=g2(1);return 'unreached';});
tl(fn()=>iterator_to_array(g1d(1)));
tl(fn()=>iterator_to_array(g1d()));
tl(fn()=>iterator_to_array(g0()));
tl(fn()=>iterator_to_array(g0(7)));
tl(fn()=>iterator_to_array(g0(b:7)));
tl(fn()=>iterator_to_array(gt(1)));
tl(fn()=>iterator_to_array(gt("x")));
tl(fn()=>iterator_to_array(gt("x","y")));
tl(fn()=>iterator_to_array(gt(b:"y")));
tl(fn()=>iterator_to_array(gv(),false));
tl(fn()=>iterator_to_array(gv(1),false));
tl(fn()=>iterator_to_array(gv(1,2,3),false));
tl(function(){$x=1;$g=gr($x);return $x;});
tl(function(){$x=1;$g=gr($x,2);foreach($g as $v){}return $x;});
tl(fn()=>gfin(1));
tl(fn()=>gref(1));
tl(fn()=>gret(1));
tl(fn()=>gret(1,2)->getReturn());
tl(function(){$g=gret(1,2);$g->current();return $g->getReturn();});
tl(fn()=>iterator_to_array((new K)->gm(1)));
tl(fn()=>iterator_to_array(K::gs(1)));
tl(fn()=>iterator_to_array((new K)(1)));
tl(fn()=>iterator_to_array((new K)->outer()));
tl(fn()=>(new K)->getIt());
tl(fn()=>iterator_to_array((new K)->gd()));
tl(fn()=>array_map('g2',[1,2]));
tl(fn()=>array_map(fn($x)=>iterator_to_array(g1d($x)),[1,2]));
tl(fn()=>array_map('g1d',[1])[0]->current());
tl(fn()=>iterator_to_array((function($a,$b){yield $a;})(1)));
tl(fn()=>iterator_to_array((static function($a,$b){yield $a;})(1)));
tl(fn()=>iterator_to_array((function($a,$b=2){yield $a;yield $b;})(1)));
tl(fn()=>iterator_to_array(call_user_func('g2',1)));
tl(fn()=>iterator_to_array(call_user_func_array('g2',[1])));
tl(fn()=>iterator_to_array(call_user_func_array('g2',[1,2])));
tl(fn()=>iterator_to_array(g2(...)(1)));
tl(fn()=>iterator_to_array(new Agg));
tl(fn()=>iterator_to_array(new Agg2));
tl(function(){foreach(new Agg as $v){$r[]=$v;}return $r;});
tl(function(){$g=(function(){yield from g2(1);})();return iterator_to_array($g);});
tl(function(){$g=(function(){try{yield from g2(1);}catch(ArgumentCountError $e){yield 'caught';}})();return iterator_to_array($g);});
tl(function(){$g=(function(){yield 1; $x=g2(1); yield 2;})();$r=[];try{foreach($g as $v){$r[]=$v;}}catch(Error $e){$r[]=get_class($e);} $r[]=$g->valid(); return $r;});
tl(function(){$f=new Fiber(function(){return iterator_to_array(g2(1));});try{$f->start();}catch(Error $e){return get_class($e);} });
tl(function(){$g=g2(b:1,a:2);return iterator_to_array($g);});
tl(function(){$g=g2(b:1);return 1;});
tl(function(){$g=g1d(b:1);return 1;});
tl(function(){$g=new ReflectionGenerator(g1d(1));return $g->getExecutingLine()>0;});

