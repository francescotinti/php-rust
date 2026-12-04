<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",$e->getLine(),"\n";}}
class U{}
$c=function(int $a,$b=2){return $a+$b;}; t(fn()=>$c->__invoke(1));t(fn()=>$c->__invoke("3",4));t(fn()=>$c->__invoke());t(fn()=>$c->__invoke("x"));t(fn()=>$c->__invoke(b:5,a:1));t(fn()=>$c->__invoke(1,2,3));t(fn()=>$c->__invoke(z:1));t(fn()=>$c->__invoke(1,a:2));
$r=function(&$x){$x++;return $x;}; $v=1; t(fn()=>$r->__invoke($v)); echo $v,"\n"; t(fn()=>$r->__invoke(5));
$arr=['k'=>1]; $r->__invoke($arr['k']); $r->__invoke($arr['new']); var_dump($arr); $o=new stdClass; $r->__invoke($o->p); var_dump($o);
$s=static fn()=>isset($this); t(fn()=>$s->__invoke());
class K{private $p=42; function get(){return function(){return $this->p;};} static function st(){return static function(){return static::class;};}} class K2 extends K{}
t(fn()=>(new K)->get()->__invoke());t(fn()=>K2::st()->__invoke());
$b=Closure::bind(function(){return $this->p;},new K,K::class); t(fn()=>$b->__invoke());
t(fn()=>call_user_func([$c,'__invoke'],1,1));t(fn()=>call_user_func_array([$c,'__invoke'],['b'=>3,'a'=>1]));t(fn()=>array_map([$c,'__invoke'],[1,2],[3,4]));
t(fn()=>is_callable([$c,'__invoke']));t(fn()=>method_exists($c,'__invoke'));t(fn()=>is_callable([$c,'__INVOKE']));t(fn()=>$c->__INVOKE(1));
$m='__invoke'; t(fn()=>$c->$m(2));t(fn()=>$c->__invoke(...)(3));t(fn()=>Closure::fromCallable([$c,'__invoke'])(4));t(fn()=>(new ReflectionMethod($c,'__invoke'))->invoke($c,5));
t(fn()=>$c?->__invoke(6));t(fn()=>strlen(...)->__invoke("abc"));t(fn()=>strlen(...)->__invoke());t(fn()=>(fn()=>yield 1)->__invoke()->current());
t(fn()=>$c->__invoke(...[1,2]));t(fn()=>$c->__invoke(...['a'=>1]));t(fn()=>[$c,'__invoke'](7));t(fn()=>$c->__invoke(null));
function gen(){ $g=function(...$a){return $a;}; return $g->__invoke(1,x:2); } t(fn()=>gen());
t(fn()=>$c->call(new U,1));t(fn()=>$c->bindTo(null)->__invoke(1));t(fn()=>(clone $c)->__invoke(8));
$strict=function(self $x){}; t(fn()=>$strict->__invoke(1));
