<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
enum Z:int{case Zero=0;case One=1; static function viaSelf(...$x){return self::from(...$x);} static function viaStatic(...$x){return static::tryFrom(...$x);} function viaInst(...$x){return $this::from(...$x);}}
enum S:string{case Emp='';case A='a';}
enum U{case A;}
function gen(){$x=yield 1;yield $x;}
$z='Z';$from='from';$cl=function($a=1){return $a;};

t(fn()=>Z::from(...['k'=>1,5]));
t(fn()=>S::from(...['k'=>1,'q']));
t(fn()=>Z::tryFrom(...['k'=>1,[]]));
t(fn()=>S::tryFrom(...['k'=>1,new stdClass]));
t(fn()=>Z::from(...['k'=>1,[]]));
t(fn()=>Z::from(...['k'=>1,'x']));
t(fn()=>$z::from(...['k'=>1,5]));
t(fn()=>Z::$from(...['k'=>1,5]));
t(fn()=>Z::viaSelf(...['k'=>1,5]));
t(fn()=>Z::viaStatic(...['k'=>1,[]]));
t(fn()=>Z::One->viaInst(...['k'=>1,5]));
t(fn()=>Z::from(...['value'=>5,7]));
t(fn()=>Z::from(...['value'=>1,7]));
t(fn()=>Z::tryFrom(...['value'=>1,7]));
t(fn()=>Z::from(...['k'=>1],...[5]));
t(fn()=>Z::from(...[5],...['k'=>1]));
t(fn()=>Z::from(...[5,'k'=>1]));
t(fn()=>Z::from(...['value'=>5],...['value'=>1]));
t(fn()=>Z::cases(...['k'=>1,5]));
t(fn()=>U::cases(...['k'=>1,5]));
t(fn()=>U::from(...['k'=>1,5]));
t(function(){$g=gen();$g->current();return $g->send(...['k'=>1,5]);});
t(function(){$g=gen();$g->current();return $g->send(...['value'=>7,5]);});
t(function(){$g=gen();return $g->throw(...['k'=>1,new Exception('t')]);});
t(fn()=>$cl->bindTo(...['k'=>1,5]));
t(fn()=>$cl->call(...['k'=>1,5]));
t(fn()=>$cl->__invoke(...['k'=>1,5]));
t(fn()=>$cl->bindTo(...['newThis'=>null,5]));
t(function(){$f=new Fiber(fn($a=1)=>$a);$f->start(...['k'=>1,5]);return $f->getReturn();});
t(fn()=>(new WeakMap)->offsetGet(...['k'=>1,5]));
t(fn()=>(new Exception('m'))->getMessage(...['k'=>1,5]));
t(fn()=>(new ArrayObject([1]))->count(...['k'=>1,5]));
t(fn()=>Closure::fromCallable(...['k'=>1,'nope']));
t(fn()=>Closure::bind(...['k'=>1,5]));
t(fn()=>DateTime::createFromFormat(...['k'=>1,'bad']));
t(fn()=>WeakReference::create(...['k'=>1,5]));
