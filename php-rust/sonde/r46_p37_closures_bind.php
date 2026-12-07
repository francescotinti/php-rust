<?php
function t($n,$f){ echo "#$n "; try { $r=$f(); } catch(Throwable $x){ $r=get_class($x).':'.$x->getMessage(); } echo '|',is_scalar($r)||$r===null?var_export($r,true):(is_array($r)?json_encode($r):(($r instanceof Closure)?'closure':get_class($r))),"\n"; }
set_error_handler(function($n,$s,$f,$l){ echo '[',$n,':',substr($s,0,40),']'; return true; });

class P { private $v='pv'; protected static $sp='sp'; function im(){ return 'im:'.static::class; } static function sm(){ return 'sm:'.static::class; } private function pm(){ return 'pm'; } function mk(){ return $this->im(...); } function mkp(){ return $this->pm(...); } function mks(){ return static::sm(...); } function mkself(){ return self::im(...); } function gc(){ return fn()=>get_class(); } function __call($n,$a){ return "call:$n"; } static function __callStatic($n,$a){ return "cs:$n"; } }
class Q extends P { function im(){ return 'Qim:'.static::class; } }
class U { public $w='uw'; }
trait T1 { function tm(){ return 'tm:'.self::class.':'.static::class; } static function ts(){ return static::class; } }
class W { use T1 { tm as protected am; } function get(){ return [$this->tm(...), $this->am(...), static::ts(...)]; } }
$rf=fn($c)=>(function($c){ $r=new ReflectionFunction($c); return [$r->getClosureThis()?get_class($r->getClosureThis()):null, $r->getClosureScopeClass()?->name, $r->getClosureCalledClass()?->name, $r->isStatic()]; })($c);
t(1,fn()=>(new Q)->mk()());
t(2,fn()=>(new Q)->mkp()());
t(3,fn()=>(new Q)->mks()());
t(4,fn()=>(new Q)->mkself()());
t(5,fn()=>$rf((new Q)->mk()));
t(6,fn()=>$rf((new Q)->mks()));
t(7,fn()=>$rf(P::sm(...)));
t(8,fn()=>(new Q)->gc()());
t(9,fn()=>Closure::bind(fn()=>$this->v, new Q, P::class)());
t(10,fn()=>Closure::bind(fn()=>static::$sp, null, Q::class)());
t(11,fn()=>(fn()=>$this->w)->call(new U));
t(12,fn()=>(new Q)->mk()->bindTo(new P)());
t(13,fn()=>(new Q)->mk()->bindTo(new U));
t(14,fn()=>(new Q)->mk()->bindTo(null));
t(15,fn()=>(new Q)->mk()->bindTo(new Q, U::class));
t(16,fn()=>P::sm(...)->bindTo(new P));
t(17,fn()=>(static fn()=>1)->bindTo(new U));
t(18,fn()=>(function(){ return get_class($this); })->bindTo(new U, 'ArrayObject'));
t(19,fn()=>(function(){ return get_class($this); })->bindTo(new ArrayObject([]), ArrayObject::class)());
t(20,fn()=>array_map(fn($c)=>$c(), (new W)->get()));
t(21,fn()=>(new P)->nope(...)());
t(22,fn()=>P::nope(...)());
t(23,fn()=>Closure::fromCallable([new Q,'im'])());
t(24,fn()=>Closure::fromCallable('P::sm')());
t(25,fn()=>Closure::fromCallable([new P,'pm'])());
t(26,fn()=>Closure::fromCallable('P::im'));
t(27,fn()=>(new ReflectionMethod('P','pm'))->getClosure(new Q)());
t(28,fn()=>(new ReflectionMethod('Q','im'))->getClosure(new Q)());
t(29,fn()=>(new ReflectionMethod('P','im'))->getClosure(new Q)());
t(30,fn()=>(new ReflectionMethod('\P','sm'))->getClosure()());
t(31,fn()=>(new ReflectionMethod('P','im'))->getClosure(new U));
t(32,function(){ $a=[3,1,2]; usort($a, (new class { function cmp($x,$y){ return $x<=>$y; } function get(){ return $this->cmp(...); } })->get()); return $a; });
t(33,fn()=>get_class());
t(34,fn()=>(new class { function f(){ return (static fn()=>get_class())(); } })->f() === 'x');
t(35,fn()=>is_callable([new P,'pm']).'/'.is_callable('P::sm').'/'.is_callable([new P,'zz']));
t(36,fn()=>call_user_func([new Q,'parent::im']));
t(37,fn()=>Q::sm().'|'.(new Q)->im());
t(38,function(){ $c=function(){ return isset($this->v)?$this->v:'no'; }; return [Closure::bind($c,new P,P::class)(), Closure::bind($c,new P)()]; });
echo "#39 end\n";
