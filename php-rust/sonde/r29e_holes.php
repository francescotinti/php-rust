<?php
set_error_handler(function($no,$s){echo "[E$no:$s]";return true;});
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",x($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function x($v){ if($v instanceof Closure) return 'Closure'; if($v instanceof UnitEnum) return 'enum:'.$v->name; if(is_object($v)) return 'obj:'.get_class($v); if(is_array($v)) return '['.implode(',',array_map(fn($k,$w)=>(is_int($k)?'':$k.'=>').x($w),array_keys($v),$v)).']'; return var_export($v,true);}
function nm($c){ $n=null; is_callable($c,false,$n); $r=new ReflectionFunction($c); $t=$r->getClosureThis(); $s=$r->getClosureScopeClass(); $cc=$r->getClosureCalledClass(); return [$n,$r->getName(),$t?get_class($t):null,$s?$s->name:null,$cc?$cc->name:null,$r->isStatic()];}

function g($a,$b){yield $a;yield $b;}
function g2($a,$b=2,...$r){yield [$a,$b,$r];}
function h(int $a,$b,$c=3){return [$a,$b,$c,func_get_args()];}
function r(&$a,$b){$a=9;return $b;}
class HC{ function __construct(public int $a,public $b=2,public $c=3){} function m($a,$b,$c=3){return [$a,$b,$c];} static function s($a,$b,$c=3){return [$a,$b,$c];} function gm($a,$b){yield $a;}
 static function gs($a,$b){yield from [$a,$b];} function __invoke($a,$b){return [$a,$b];} function __destruct(){echo "[d]";} }
class Arg{ function __construct(public $n){} function __destruct(){echo "[~",$this->n,"]";} }
function loc($f){try{$f();return 'none';}catch(Throwable $e){return [get_class($e),$e->getMessage(),$e->getLine(),array_map(fn($fr)=>($fr['class']??'').($fr['function']??'').':'.count($fr['args']??[]),array_slice($e->getTrace(),0,2))];}}
t(fn()=>loc(fn()=>g(1)));
t(fn()=>loc(fn()=>iterator_to_array(g(1))));
t(fn()=>loc(fn()=>g(b:1)));
t(fn()=>loc(fn()=>iterator_to_array(g(...['b'=>1]))));
t(fn()=>loc(fn()=>array_map('g',[1])));
t(fn()=>loc(fn()=>call_user_func_array('g',['b'=>1])));
t(fn()=>loc(fn()=>call_user_func('g',1)));
t(fn()=>loc(function(){foreach(g(1) as $v){}}));
t(fn()=>loc(function(){$x=(function(){yield from g(1);})();foreach($x as $v){}}));
t(fn()=>loc(fn()=>g2()));
t(fn()=>loc(fn()=>iterator_to_array(g2(b:5))));
t(fn()=>loc(fn()=>iterator_to_array(g2(...['z'=>5]))));
t(fn()=>iterator_to_array(g2(1,z:5)));
t(fn()=>loc(fn()=>(new HC(1))->gm(1)));
t(fn()=>loc(fn()=>(new HC(1))->gm(b:1)));
t(fn()=>loc(fn()=>HC::gs(b:1)));
t(fn()=>loc(fn()=>HC::gs(...['b'=>1])));
t(fn()=>loc(fn()=>iterator_to_array((HC::gs(...))(...['b'=>1]))));
t(fn()=>loc(fn()=>h(b:1)));
t(fn()=>loc(fn()=>h(c:1,a:'x')));
t(fn()=>loc(fn()=>h(c:1,a:'5')));
t(fn()=>loc(fn()=>h('x',c:1)));
t(fn()=>loc(fn()=>h(new Arg(1),c:new Arg(2))));
t(fn()=>loc(fn()=>h(c:new Arg(3),b:new Arg(4))));
t(fn()=>loc(fn()=>call_user_func_array('h',['c'=>new Arg(5)])));
t(fn()=>loc(fn()=>new HC(c:1)));
t(fn()=>loc(fn()=>new HC(b:1,a:'x')));
t(fn()=>loc(fn()=>new HC(...['c'=>1])));
t(fn()=>loc(fn()=>(new HC(1))->m(c:1)));
t(fn()=>loc(fn()=>(new HC(1))->m(b:1)));
t(fn()=>loc(fn()=>HC::s(b:1)));
t(fn()=>loc(fn()=>(new HC(1))(...['b'=>1])));
t(fn()=>loc(fn()=>(HC::s(...))(...['b'=>1])));
t(fn()=>loc(fn()=>((new HC(1))->m(...))(...['c'=>1])));
t(fn()=>loc(fn()=>(new ReflectionClass('HC'))->newInstance(...['c'=>1])));
t(function(){$v=1;return [loc(function()use(&$v){r(b:1);}),$v];});
t(function(){$v=1;return [loc(function()use(&$v){call_user_func_array('r',['b'=>1]);}),$v];});
t(function(){try{h(b:1);}catch(Error $e){}finally{return 'fin';}});
t(function(){set_error_handler(fn()=>true);try{return loc(fn()=>h(b:1));}finally{restore_error_handler();}});
t(fn()=>loc(fn()=>(function($a,$b){return func_num_args();})(...['b'=>1])));
t(fn()=>loc(fn()=>(static fn($a,$b)=>1)(...['b'=>1])));
t(fn()=>(function($a=1,...$r){return [func_num_args(),func_get_args(),$r];})(...['b'=>1]));
t(fn()=>(function($a=1,$b=2){return [func_num_args(),func_get_args()];})(...['b'=>1]));
