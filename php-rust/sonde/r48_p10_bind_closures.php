<?php
function t($n,$f){ echo "\n#$n "; try { $r=$f(); if($r instanceof Generator){ $r=iterator_to_array($r,false); } echo '|',is_object($r)?get_class($r):json_encode($r); } catch(Throwable $e){ echo '|',get_class($e),':',$e->getMessage(),'@',$e->getLine(); } echo ' ;'; }

set_error_handler(function($no,$s){ echo "[E$no:$s]"; return true; });
class PA { private $x='pa'; protected static $st='S'; function m(){ return 'm'.$this->x; } static function sm(){ return 'sm'.static::class; } function mk(){ return fn()=>$this->x; } function mks(){ return static fn()=>static::class; } function fc(){ return $this->m(...); } function sfc(){ return static::sm(...); } function __call($n,$a){ return 'call'.$n; } }
class PB extends PA { private $x='pb'; }
class PU { public $x='pu'; }
t(1,fn()=>Closure::bind(fn()=>$this->x, new PA, PA::class)());
t(2,fn()=>Closure::bind(fn()=>$this->x, new PB, PA::class)());
t(3,fn()=>(fn()=>$this->x)->call(new PB));
t(4,fn()=>(new PA)->mk()->bindTo(new PB)());
t(5,fn()=>(new PA)->mks()->bindTo(new PB));
t(6,fn()=>(new PA)->mks()->bindTo(null, PB::class)());
t(7,fn()=>(new PA)->fc()->bindTo(new PB)());
t(8,fn()=>(new PA)->fc()->bindTo(new PU));
t(9,fn()=>(new PA)->fc()->bindTo(null));
t(10,fn()=>(new PA)->fc()->bindTo(new PA, PU::class));
t(11,fn()=>(new PB)->sfc()());
t(12,fn()=>(new PB)->sfc()->bindTo(null, PA::class)());
t(13,fn()=>Closure::bind(function(){ return get_class(); }, null, PA::class)());
t(14,fn()=>Closure::bind(fn()=>static::$st, null, PB::class)());
t(15,fn()=>Closure::bind(fn()=>1, null, 'ArrayObject'));
t(16,fn()=>Closure::bind(fn()=>1, new ArrayObject, 'ArrayObject'));
t(17,fn()=>Closure::bind(fn()=>count($this), new ArrayObject([1,2]))());
t(18,fn()=>Closure::fromCallable([new PA,'zz'])());
t(19,fn()=>Closure::fromCallable('PA::sm')());
t(20,fn()=>(new ReflectionMethod('PA','m'))->getClosure(new PB)());
t(21,fn()=>(new ReflectionMethod('PB','m'))->getClosure(new PB)());
t(22,fn()=>(new ReflectionMethod('PA','sm'))->getClosure()());
t(23,fn()=>(new ReflectionMethod('PA','m'))->getClosure(new PU));
t(24,function(){ $r=new ReflectionFunction((new PB)->sfc()); return [$r->getClosureScopeClass()?->name, $r->getClosureThis()===null, $r->isStatic()]; });
t(25,function(){ $r=new ReflectionFunction((new PB)->mk()); return [$r->getClosureScopeClass()?->name, get_class($r->getClosureThis()), $r->isStatic()]; });
t(26,fn()=>array_map((new PB)->fc(), [1]));
t(27,function(){ $a=[2,1]; usort($a, (new class { function cmp($a,$b){ return $a<=>$b; } function g(){ return $this->cmp(...); } })->g()); return $a; });
t(28,fn()=>(static fn()=>isset($this))->bindTo(new PA));
t(29,function(){ $f=function(){ return static::class; }; return [$f->bindTo(new PB)(), Closure::bind($f, null, PA::class)()]; });
t(30,fn()=>(function(){ return PA::m(); })->call(new PB));
echo "\n#31 end\n";
