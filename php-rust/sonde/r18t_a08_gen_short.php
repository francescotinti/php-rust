<?php
function x($v){return is_float($v)?'f('.var_export($v,true).')':(is_object($v)?get_class($v):(is_array($v)?'['.implode(',',array_map(fn($k,$e)=>(is_int($k)?'':$k.'=>').x($e),array_keys($v),$v)).']':var_export($v,true)));}
function tr($e){return implode(' < ',array_map(fn($f)=>(isset($f['class'])?$f['class'].$f['type']:'').$f['function'].'@'.($f['line']??'-').'('.(isset($f['args'])?implode(',',array_map('x',$f['args'])):'').')',array_slice($e->getTrace(),0,-2)));}
function t($f){static $n=0;$n++;echo "#$n ";try{$r=x($f());}catch(Throwable $e){$r=get_class($e).': '.$e->getMessage().' L'.$e->getLine().' '.basename($e->getFile()).' T['.tr($e).']';}echo $r,"\n";}

function g1($a,$b){yield $a+$b;}
function g2(int $a,$b=2,...$r){yield [$a,$b,$r];}
function g3($a){try{yield 1;}finally{echo "[fin]";}}
function g4(&$a,$b){$a=9;yield $b;}
function g5($a,$b){return 5;yield;}
function g6($a=1,$b){yield [$a,$b];}
class G{function m($a,$b){yield $a;} static function s($a){yield from [$a];} function __invoke($a){yield $a;} function __construct(public $z=0){}}
$cl=function($a,$b){yield $a;};
$st=static function($a){yield $a;};
t(fn()=>iterator_to_array(g1(1,2)));
t(fn()=>iterator_to_array(g1(1)));
t(function(){$g=g1(1);return 'made';});
t(function(){try{$g=g1();}catch(Error $e){return get_class($e).' L'.$e->getLine().' '.$e->getMessage().' T['.tr($e).']';}});
t(fn()=>iterator_to_array(g1(b:1)));
t(fn()=>iterator_to_array(g1(a:1)));
t(fn()=>iterator_to_array(g2()));
t(fn()=>iterator_to_array(g2('5')));
t(fn()=>iterator_to_array(g2('x')));
t(fn()=>iterator_to_array(g2(b:3)));
t(fn()=>iterator_to_array(g2(1,k:3)));
t(fn()=>iterator_to_array(g3()));
t(function(){$v=1;try{foreach(g4($v) as $x){}}catch(Error $e){return [$e->getMessage(),$v];}});
t(fn()=>g5(1)->getReturn());
t(fn()=>iterator_to_array(g6(5)));
t(fn()=>iterator_to_array(g6(b:5)));
t(fn()=>iterator_to_array(g6(a:5)));
t(fn()=>iterator_to_array((new G)->m(1)));
t(fn()=>iterator_to_array(G::s()));
t(fn()=>iterator_to_array((new G)()));
t(function(){global $cl;return iterator_to_array($cl(1));});
t(function(){global $st;return iterator_to_array($st());});
t(fn()=>iterator_to_array(call_user_func('g1',1)));
t(fn()=>iterator_to_array(call_user_func_array('g1',['b'=>1])));
t(fn()=>iterator_to_array(call_user_func_array('g1',['a'=>1])));
t(fn()=>iterator_to_array(call_user_func_array([new G,'m'],[1])));
t(fn()=>array_map('g1',[1]));
t(fn()=>array_map(fn($g)=>iterator_to_array($g),array_map('g1',[1],[2])));
t(function(){$f=g1(...);return iterator_to_array($f(1));});
t(function(){$f='g1';return iterator_to_array($f(...[1]));});
t(function(){$f='g1';return iterator_to_array($f(...['b'=>1]));});
t(function(){$g=(function(){yield from g1(1);})();return iterator_to_array($g);});
t(function(){$g=(function(){try{yield from g1(1);}catch(Error $e){yield 'caught';}})();return iterator_to_array($g);});
t(function(){foreach(g3() as $x){}return 1;});
t(fn()=>(new ReflectionFunction('g1'))->invoke(1));
t(fn()=>(new ReflectionFunction('g1'))->isGenerator());
t(function(){$r=[];set_error_handler(function($n,$s)use(&$r){$r[]=$s;return true;});try{$g=g2(1.5);$r[]=iterator_to_array($g);}catch(Error $e){$r[]=$e->getMessage();}restore_error_handler();return $r;});
