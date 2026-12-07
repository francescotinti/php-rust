<?php
function t($n,$f){ echo "#$n "; try { $r=$f(); echo is_scalar($r)||$r===null?var_export($r,true):json_encode($r); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),'@',$e->getLine(); } echo "\n"; }

set_error_handler(function($no,$s,$f,$l){ echo "[E$no:$s]"; return true; });
class A { private $p='ap'; function m(){ return $this->p; } static function sm(){ return static::class; } function mk(){ return function(){ return $this->p; }; } function smk(){ return static function(){ return isset($this)?1:static::class; }; } }
class B extends A {} class U { private $p='up'; }
t(1,fn()=>Closure::bind(fn()=>$this->p, new A, A::class)());
t(2,fn()=>(function(){ return $this->p; })->call(new U));
t(3,fn()=>var_export((new A)->m(...)->bindTo(new U),true));
t(4,fn()=>(new A)->m(...)->bindTo(new B)());
t(5,fn()=>var_export((new A)->m(...)->bindTo(null),true));
t(6,fn()=>var_export((new A)->m(...)->bindTo(new A, U::class),true));
t(7,fn()=>var_export(A::sm(...)->bindTo(new A),true));
t(8,fn()=>A::sm(...)->bindTo(null, B::class)===null);
t(9,fn()=>var_export((static fn()=>1)->bindTo(new A),true));
t(10,fn()=>(static fn()=>static::class)->bindTo(null, A::class)());
t(11,fn()=>var_export((fn()=>1)->bindTo(new A, 'ArrayObject'),true));
t(12,fn()=>var_export((fn()=>1)->bindTo(new ArrayObject, 'ArrayObject'),true));
t(13,fn()=>(fn()=>get_class($this))->bindTo(new ArrayObject)());
t(14,fn()=>(new A)->mk()->bindTo(new U, U::class)());
t(15,fn()=>(new A)->mk()->call(new U));
t(16,fn()=>var_export(Closure::bind('strlen', null),true));
t(17,fn()=>Closure::fromCallable('strlen')->bindTo(null)('abc'));
t(18,fn()=>var_export(Closure::fromCallable('strlen')->bindTo(new A),true));
t(19,fn()=>(new ReflectionMethod('A','m'))->getClosure(new B)());
t(20,fn()=>(new ReflectionMethod('B','sm'))->getClosure()());
t(21,fn()=>(new ReflectionFunction((new A)->m(...)))->getClosureScopeClass()->name);
t(22,fn()=>(new ReflectionFunction(B::sm(...)))->getClosureCalledClass()->name);
t(23,function(){ $o=new B; return Closure::fromCallable([$o,'sm'])(); });
t(24,function(){ $c=function(){ return get_class(); }; return @Closure::bind($c,null,A::class)(); });
t(25,function(){ $c=function(){ return static::class; }; return Closure::bind($c,new B,A::class)(); });
t(26,function(){ $r=[]; foreach([new A,new B] as $o){ $r[]=(fn()=>static::class)->call($o); } return $r; });
t(27,function(){ $u=$undef.(string)var_export((static fn()=>1)->bindTo(new A),true); return $u; });
echo "#28 end\n";
