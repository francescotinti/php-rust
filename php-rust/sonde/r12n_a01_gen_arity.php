<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",basename($e->getFile()),":",$e->getLine(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function j($v){return json_encode($v);}

function g2($a,$b){yield $a+$b;}
function gd($a,$b=5,...$r){yield [$a,$b,$r];}
function gr(&$a,$b){$a=9;yield $b;}
function gt(int $a,string $b){yield 1;}
function gn($a,$b){try{yield 1;}finally{echo "[fin]";}}
function gyf($a){yield from g2($a);}
class G{function m($a,$b){yield 1;} static function s($a,$b){yield 2;} function __invoke($a,$b){yield 3;}
 function __construct(public $g=null){}
 function inner(){return $this->m(1);} static function sinner(){return static::s(1);} function __call($n,$a){return g2(...$a);} }
class G2 extends G{function m($a,$b,$c=null){yield 4;}}
$log=[];
t(fn()=>g2(1));
t(fn()=>g2());
t(fn()=>g2(...[1]));
t(fn()=>g2(...[]));
t(fn()=>gd());
t(fn()=>iterator_to_array(gd(1)));
t(fn()=>iterator_to_array(gd(1,2,3,4)));
t(function(){$x=1;return gr($x);});
t(function(){$x=1;try{gr($x);}catch(Error $e){} return $x;});
t(fn()=>gt(1));
t(fn()=>gt("x"));
t(fn()=>gn(1));
t(fn()=>iterator_to_array(gyf(1)));
t(function(){$g=gyf(1);return get_class($g);});
t(fn()=>(new G)->m(1));
t(fn()=>G::s(1));
t(fn()=>(new G)(1));
t(fn()=>(new G)->inner());
t(fn()=>G::sinner());
t(fn()=>(new G2)->m(1));
t(fn()=>iterator_to_array((new G2)->m(1,2)));
t(fn()=>(new G)->zz(1));
t(fn()=>iterator_to_array((new G)->zz(1,2)));
t(function(){$c=function($a,$b){yield 1;};return $c(1);});
t(function(){$c=static function($a,$b){yield 1;};return $c();});
t(function(){$c=g2(...);return $c(1);});
t(function(){$c=(new G)->m(...);return $c(1);});
t(function(){$c=G::s(...);return $c(1);});
t(fn()=>call_user_func('g2',1));
t(fn()=>call_user_func_array('g2',[1]));
t(fn()=>call_user_func_array([new G,'m'],[1]));
t(fn()=>call_user_func_array('G::s',['b'=>1]));
t(fn()=>array_map('g2',[1,2]));
t(fn()=>array_map(fn($x)=>get_class(gd($x)),[1,2]));
t(function(){$r=[];foreach([1,2] as $v){try{g2($v);}catch(ArgumentCountError $e){$r[]=$e->getLine();}}return $r;});
t(function(){try{g2(1);}catch(Error $e){return [count($e->getTrace())>0,$e->getTrace()[0]['function'],$e->getTrace()[0]['args']??null];}});
t(function(){try{(new G)->m(1);}catch(Error $e){return [$e->getTrace()[0]['function'],$e->getTrace()[0]['class']??null,$e->getPrevious()];}});
t(function(){$g=g2(1,2);return $g->current();});
t(function(){function lg($a,$b){echo "[body]";yield 1;} try{lg(1);}catch(Error $e){return "caught";}});
t(function(){$g=(function($a,$b=2){yield $a;yield $b;})(7);return iterator_to_array($g);});
t(fn()=>(new ReflectionFunction('g2'))->invoke(1));
t(fn()=>(new ReflectionMethod('G','m'))->invoke(new G,1));
t(function(){$f=new Fiber(function(){try{g2(1);}catch(Error $e){return get_class($e);}});$f->start();return $f->getReturn();});
t(function(){$r=usort($a,fn($x,$y)=>0);return 1;});
t(function(){set_error_handler(fn()=>true);try{return get_class(g2(1,2,3));}finally{restore_error_handler();}});
