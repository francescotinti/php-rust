<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",basename($e->getFile()),":",$e->getLine(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function j($v){return json_encode($v);}

function g2($a,$b){yield $a+$b;}
function gd($a,$b,$c=5){yield 1;}
class G{function m($a,$b){yield 1;} static function s($a,$b){yield 2;} function __invoke($a,$b){yield 3;}}
function ln($f){try{$f();return 'none';}catch(Throwable $e){return get_class($e).'@'.basename($e->getFile()).':'.$e->getLine();}}
t(fn()=>iterator_to_array(g2(1)));
t(fn()=>g2(1)->current());
t(function(){foreach(g2(1) as $v){} return 1;});
t(fn()=>[...g2(1)]);
t(fn()=>iterator_to_array(gd(1)));
t(fn()=>iterator_to_array((new G)->m(1)));
t(fn()=>iterator_to_array(G::s(1)));
t(fn()=>iterator_to_array((new G)(1)));
t(fn()=>iterator_count(g2()));
t(fn()=>g2(1)->send(1));
t(fn()=>g2(1)->valid());
t(fn()=>g2(1)->next());
t(fn()=>g2(1)->key());
t(fn()=>g2(1)->rewind());
t(fn()=>g2(1)->getReturn());
t(fn()=>g2(1)->throw(new Exception('x')));
t(fn()=>ln(fn()=>iterator_to_array(g2(1))));
t(fn()=>ln(fn()=>g2(1)->current()));
t(fn()=>ln(function(){foreach(g2(1) as $v){}}));
t(fn()=>ln(fn()=>iterator_to_array((new G)->m(1))));
t(fn()=>ln(fn()=>iterator_to_array(G::s(1))));
t(fn()=>ln(fn()=>iterator_to_array((new G)(1))));
t(fn()=>ln(fn()=>iterator_to_array(call_user_func('g2',1))));
t(fn()=>ln(fn()=>iterator_to_array(call_user_func_array('g2',[1]))));
t(fn()=>ln(fn()=>iterator_to_array((function($a,$b){yield 1;})(1))));
t(fn()=>ln(fn()=>iterator_to_array((function(){yield from g2(1);})())));
t(function(){try{iterator_to_array(g2(1));}catch(Error $e){return [$e->getLine(),basename($e->getFile()),$e->getTrace()[0]['function'],$e->getTrace()[0]['line']??null];}});
t(function(){try{foreach(g2(1) as $v){}}catch(Error $e){return [$e->getLine(),basename($e->getFile()),$e->getTrace()[0]['function'],$e->getTrace()[0]['line']??null];}});
t(function(){try{iterator_to_array(g2(1));}catch(Error $e){return preg_replace('~/\S+/~','',explode("\n",(string)$e)[0]);}});
t(function(){try{iterator_to_array(g2(1));}catch(Error $e){return preg_replace('~/\S+/~','',$e->getTraceAsString());}});
t(function(){try{iterator_to_array((new G)->m(1));}catch(Error $e){return preg_replace('~/\S+/~','',$e->getTraceAsString());}});
iterator_to_array(g2(1));
