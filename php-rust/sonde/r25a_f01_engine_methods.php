<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}

class K{private $p=7; function g(){return $this->p;}}
function gen(){ $x=yield 1; $y=yield $x; return $y;}

t(fn()=>(function(){$f=function(){return $this->p;};return Closure::bind(...['closure'=>$f],...[new K,K::class])();})());
t(fn()=>(function(){$f=function(){return $this->p;};return Closure::bind(...['closure'=>$f,'newThis'=>new K],...[K::class])();})());
t(fn()=>(function(){$f=function(){return $this->p;};return Closure::bind(...['closure'=>$f,'newThis'=>new K,'newScope'=>K::class],...[1])();})());
t(fn()=>(function(){$f=function(){return $this->p;};return $f->bindTo(...['newThis'=>new K],...[K::class])();})());
t(fn()=>(function(){$f=function(){return $this->p;};return $f->bindTo(...['newThis'=>new K,'newScope'=>K::class],...[1])();})());
t(fn()=>(function(){$f=function(){return $this->p;};return $f->bindTo(...['newScope'=>K::class],...[new K])();})());
t(fn()=>(function(){$f=function(){return $this->p;};return $f->bindTo(...['newThis'=>new K],...['newThis'=>new K])();})());
t(fn()=>(function(){$f=function($a){return $this->p+$a;};return $f->call(...['newThis'=>new K],...[1]);})());
t(fn()=>(function(){$f=function($a){return $this->p+$a;};return $f->call(new K,...['a'=>1]);})());
t(fn()=>Closure::fromCallable(...['callback'=>'strlen'])('abc'));
t(fn()=>Closure::fromCallable(...['callback'=>'strlen'],...[1])('abc'));
t(fn()=>Closure::fromCallable(...['callable'=>'strlen'])('abc'));
t(fn()=>(function(){$g=gen();$g->current();return $g->send(...['value'=>5]);})());
t(fn()=>(function(){$g=gen();$g->current();return $g->send(...['value'=>5],...[6]);})());
t(fn()=>(function(){$g=gen();$g->current();return $g->send(...['v'=>5]);})());
t(fn()=>(function(){$g=gen();$g->current();return $g->send(...['value'=>5],...['value'=>6]);})());
t(fn()=>(function(){$g=gen();$g->current();try{$g->throw(...['exception'=>new Exception('x')]);}catch(Exception $e){return $e->getMessage();}})());
t(fn()=>(function(){$g=gen();$g->current();try{$g->throw(...['exception'=>new Exception('x')],...[1]);}catch(Exception $e){return $e->getMessage();}})());
t(fn()=>(function(){$w=new WeakMap;$k=new stdClass;$w->offsetSet(...['object'=>$k],...[5]);return $w[$k];})());
t(fn()=>(function(){$w=new WeakMap;$k=new stdClass;$w->offsetSet(...['object'=>$k,'value'=>5],...[5]);return count($w);})());
t(fn()=>WeakReference::create(...['object'=>new K],...[1])::class);
t(fn()=>(function(){$k=new K;return WeakReference::create(...['object'=>$k])->get()::class;})());
t(fn()=>(function(){$f=new Fiber(...['callback'=>fn($a)=>$a+1]);$f->start(4);return $f->getReturn();})());
t(fn()=>(function(){$f=new Fiber(fn(...$a)=>$a);$f->start(...['x'=>4],...[5]);return $f->getReturn();})());
t(fn()=>(function(){$f=new Fiber(fn($a,$b=0)=>[$a,$b]);$f->start(...['a'=>4],...[5]);return $f->getReturn();})());
t(fn()=>SplFixedArray::fromArray(...['array'=>[1,2]])->getSize());
t(fn()=>SplFixedArray::fromArray(...['array'=>[1,2]],...[false])->getSize());
t(fn()=>SplFixedArray::fromArray(...['array'=>[1,2]],...[false,1])->getSize());
t(fn()=>SplFixedArray::fromArray(...['array'=>[1,2],'preserveKeys'=>false])->getSize());
t(fn()=>(new Exception(...['message'=>'m','code'=>3],...[new Exception('p')]))->getPrevious()->getMessage());
t(fn()=>(new Exception(...['previous'=>new Exception('p'),'message'=>'m'],...[3]))->getCode());
t(fn()=>(new Exception(...['message'=>'m'],...['message'=>'n']))->getMessage());
t(fn()=>(new Exception(...['code'=>1,2]))->getMessage());
t(fn()=>(new ErrorException(...['message'=>'m','severity'=>2],...['f.php',7]))->getLine());
t(fn()=>(new ErrorException(...['message'=>'m'],...[1,2,'f.php',7,null]))->getSeverity());
t(fn()=>(new ErrorException(...['message'=>'m'],...[1,2,'f.php',7,null,9]))->getSeverity());
t(fn()=>(new TypeError(...['message'=>'m'],...[4]))->getCode());
t(fn()=>(new ArgumentCountError(...['message'=>'m'],...[4,null,5]))->getCode());
t(fn()=>(new JsonException(...['code'=>4],...[null]))->getCode());
t(fn()=>(new DateInterval(...['duration'=>'P1D']))->d);
t(fn()=>(new DateInterval(...['duration'=>'P1D'],...[1]))->d);
