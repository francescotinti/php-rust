<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function L($s,$v=null){global $LOG;$LOG[]=$s;return $v;}
function lg(){global $LOG;$l=$LOG;$LOG=[];return $l;}
function tr($e){return array_map(fn($f)=>($f['class']??'').($f['type']??'').$f['function'].'('.json_encode($f['args']??null).')@'.($f['line']??'-'),array_slice($e->getTrace(),0,2));}
function ca($f){try{return $f();}catch(Throwable $e){return [get_class($e),$e->getMessage(),$e->getLine(),tr($e)];}}
function f($a=1,$b=2){return [$a,$b];}
class C{public $p; function __construct($a=1,$b=2){$this->p=[$a,$b];} function m($a=1,$b=2){return [$a,$b];} static function s($a=1,$b=2){return [$a,$b];}
 static function h($a,$b,$c=3){return [$a,$b,$c,func_get_args()];} static function sv($a=1,...$r){return [$a,$r,func_get_args(),debug_backtrace()[0]['args']];}
 static function g($a,$b=2,...$r){yield [$a,$b,$r];} static function ti(int $a,int ...$r){return [$a,$r];}
 #[\Deprecated("old")] static function dep($a=1,$b=2){return [$a,$b];}
 static function th($a=1,...$r){throw new RuntimeException('in');}
 function __invoke($a=1,...$r){return [$a,$r];}}
class M{function __call($n,$x){return [$n,$x,func_get_args(),debug_backtrace()[0]['args']];} static function __callStatic($n,$x){return [$n,$x,debug_backtrace()[0]['args']];}}
class T{function __call($n,$x){throw new LogicException(json_encode($x));} static function __callStatic($n,$x){throw new LogicException(json_encode($x));}}
$o=new C;$M=new M;$T=new T;$cc='C';$mm='m';$ff='f';$zz='zz';

t(function(){$r=[];for($i=0;$i<50;$i++){try{$r[]=[1,C::s(...['zz'=>1,5]),3];}catch(Error $e){$r[]=$i;}}return [count($r),array_sum($r)];});
t(function(){$r=0;for($i=0;$i<50;$i++){try{$r+=f(1,C::s(...['b'=>1],...['b'=>2]))[0];}catch(Error $e){$r+=$i;}}return $r;});
t(function(){$r=0;for($i=0;$i<50;$i++){try{$x=new C(...['a'=>1,5]);}catch(Error $e){$r+=$i;}}return $r;});
t(function(){global $o;$r=0;for($i=0;$i<50;$i++){try{$x=$o->m(1,...['a'=>1,5]);}catch(Error $e){$r+=$i;}finally{$r++;}}return $r;});
t(function(){$g=(function(){L('g1');yield 'a'=>1;L('g2');yield 5;L('g3');yield 6;L('g4');})();try{C::s(...$g);}catch(Error $e){return [$e->getMessage(),lg(),$g->valid()];}});
t(function(){$g=(function(){L('g1');yield 'a'=>1;L('g2');yield 'a'=>5;L('g3');})();try{C::sv(...$g);}catch(Error $e){return [$e->getMessage(),lg(),$g->valid()];}});
t(function(){$g=(function(){yield 'a'=>1;yield 5;})();$h=(function(){L('h1');yield 'b'=>1;L('h2');})();try{C::s(...$g,...$h);}catch(Error $e){return [$e->getMessage(),lg()];}});
t(function(){$x=1;$y=2;$r=C::sv(...['k'=>&$x],...[&$y]);$x=9;$y=8;return $r;});
t(function(){$x=1;$a=['b'=>&$x];$r=C::s(...$a,...[5]);$x=9;return [$r,$a];});
t(fn()=>C::sv(...[1=>'a',0=>'b'],...['k'=>1],...[7=>'c',3=>'d']));
t(fn()=>C::sv(...['k'=>1],...[-1=>'a'],...['j'=>1],...[PHP_INT_MAX=>'m']));
t(fn()=>C::sv(...['5'=>'a','05'=>'b']));
t(fn()=>C::sv(...['k'=>1],...['5'=>'a','05'=>'b']));
t(fn()=>C::sv(...new ArrayIterator(['k'=>1]),...new ArrayIterator([5])));
t(fn()=>C::sv(...new ArrayIterator(['k'=>1,5])));
t(fn()=>C::sv(...new ArrayIterator(['k'=>1]),...new ArrayIterator(['k'=>2])));
t(fn()=>C::sv(...(function(){yield 'k'=>1;yield 'k'=>2;})()));
t(fn()=>C::sv(...(function(){yield 'k'=>1;})(),...(function(){yield 0=>5;yield 0=>6;})()));
t(fn()=>$M->zz(...(function(){yield 'k'=>1;yield 'k'=>2;})()));
t(fn()=>$M->zz(...new ArrayIterator(['k'=>1]),...new ArrayIterator([5])));
t(fn()=>M::zz(...(function(){yield 'k'=>1;yield 5;})()));
t(fn()=>C::sv(...(function(){yield 1.5=>1;})()));
t(fn()=>C::sv(...(function(){yield [1]=>1;})()));
t(fn()=>C::sv(...['k'=>1],...(function(){yield 'x'=>1;yield null=>2;})()));
t(fn()=>C::sv(...['k'=>1],...5));
t(fn()=>C::sv(...['k'=>1],...null));
t(fn()=>C::sv(...['k'=>1],...new stdClass));
t(fn()=>C::sv(...['k'=>1,5],...new stdClass));
t(fn()=>C::sv(...['zz'=>1,5],...L('later',[]),...L('later2',['q'=>1])) + lg());
t(function(){try{C::s(...['zz'=>1,5],...L('later',[]));}catch(Error $e){return [$e->getMessage(),lg()];}});
t(function(){try{C::s(...['a'=>1,5],...L('later',['a'=>3]));}catch(Error $e){return [$e->getMessage(),lg()];}});
t(function(){try{C::s(...['a'=>1,5],...L('later',['zz'=>3]));}catch(Error $e){return [$e->getMessage(),lg()];}});
t(function(){try{C::s(...['a'=>1],...['zz'=>3],...['a'=>1,5]);}catch(Error $e){return [$e->getMessage(),lg()];}});
t(function(){try{C::s(...['a'=>1,5],...['a'=>1,5]);}catch(Error $e){return [$e->getMessage(),lg()];}});
t(function(){try{C::sv(...['a'=>1,5],...[6],...['a'=>1]);}catch(Error $e){return [$e->getMessage(),lg()];}});
t(function(){try{M::zz(...['a'=>1],...[6],...['a'=>1,7]);}catch(Error $e){return [$e->getMessage(),lg()];}});
t(function(){try{M::zz(...['a'=>1],...[6],...['b'=>1,7],...['a'=>2]);}catch(Error $e){return [$e->getMessage(),lg()];}});
