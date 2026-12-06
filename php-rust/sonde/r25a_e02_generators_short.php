<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}

function g2($a,$b){yield $a;yield $b;}
function g2t(int $a,int $b=2,...$r){yield $a;yield from $r;}
function gd($a,$b=5){echo "[in]";yield $a=>$b;}
class GC{function m($a,$b){yield 1;} static function s($a,$b=1){yield $a;} function __invoke($a){yield $a;} function __construct(){ $this->c=function($a,$b){yield $a;}; $this->sc=static function($a,$b){yield $a;}; } public $c; public $sc;}
function tr($f){try{$r=$f();return $r instanceof Traversable?iterator_to_array($r,false):$r;}catch(Throwable $e){return [get_class($e),preg_replace('/ in .* on line \d+/','',$e->getMessage()),$e->getLine()-__LINE__,count($e->getTrace())];}}

t(fn()=>tr(fn()=>g2(1)));
t(fn()=>tr(fn()=>g2()));
t(fn()=>tr(fn()=>g2(b:1)));
t(fn()=>tr(fn()=>g2(...['b'=>1])));
t(fn()=>tr(fn()=>call_user_func_array('g2',['b'=>1])));
t(fn()=>tr(fn()=>call_user_func_array('g2',[1])));
t(fn()=>tr(fn()=>call_user_func('g2',1)));
t(fn()=>tr(fn()=>g2t()));
t(fn()=>tr(fn()=>g2t(b:1)));
t(fn()=>tr(fn()=>g2t(...['z'=>1])));
t(fn()=>tr(fn()=>g2t('x')));
t(fn()=>tr(fn()=>g2t(b:'x')));
t(fn()=>tr(fn()=>call_user_func_array('g2t',['r'=>1])));
t(fn()=>tr(fn()=>g2t(...['z'=>1],...[5])));
t(fn()=>tr(fn()=>g2t(...['a'=>1],...[5,6])));
t(fn()=>tr(fn()=>gd()));
t(fn()=>tr(fn()=>gd(b:1)));
t(fn()=>tr(fn()=>is_object(gd())));
t(fn()=>tr(fn()=>(new GC)->m(1)));
t(fn()=>tr(fn()=>(new GC)->m(b:1)));
t(fn()=>tr(fn()=>GC::s()));
t(fn()=>tr(fn()=>GC::s(b:2)));
t(fn()=>tr(fn()=>(new GC)()));
t(fn()=>tr(fn()=>((new GC)->c)(1)));
t(fn()=>tr(fn()=>((new GC)->sc)(...['b'=>1])));
t(fn()=>tr(fn()=>call_user_func_array((new GC)->c,['b'=>1])));
t(fn()=>tr(fn()=>call_user_func_array([new GC,'m'],['b'=>1])));
t(fn()=>tr(fn()=>call_user_func_array('GC::s',['b'=>1])));
t(fn()=>tr(fn()=>array_map('g2',[1])));
t(fn()=>tr(fn()=>array_map(fn($g)=>iterator_to_array($g),array_map('g2',[1],[2]))));
t(fn()=>tr(fn()=>iterator_to_array(g2(1))));
t(fn()=>tr(function(){foreach(g2(b:3) as $v){} return 1;}));
t(fn()=>tr(fn()=>(function(){yield from g2(1);})()));
t(fn()=>tr(fn()=>(function(){yield 0; yield from g2(...['b'=>1]);})()));
t(fn()=>tr(function(){$f=g2(...);return $f(1);}));
t(fn()=>tr(function(){$f=g2(...);return $f(...['b'=>1]);}));
t(fn()=>tr(function(){$f=(new GC)->m(...);return $f(...['b'=>1],...[2]);}));
t(fn()=>tr(fn()=>(new ReflectionFunction('g2'))->invoke(1)));
t(fn()=>tr(fn()=>(new ReflectionFunction('g2'))->isGenerator()));
