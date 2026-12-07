<?php
declare(strict_types=1);
function t($n,$f){ echo "#$n "; try { $r=$f(); echo is_string($r)?$r:var_export($r,true); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
set_error_handler(function($no,$s,$f,$l){ echo "[E$no:$s]"; return true; });
class W { public float|string $fs='a'; public ?float $nf=null; public self|float|null $sf=null; function __construct(public float|bool $p=1.5){} }
function wf(float|string $a, A|float|null $b=null){ return [$a,$b]; }
enum Z: int { case A=1; case B=2; }
#[\Deprecated("use n", since:"1.0")] function old($a=1){ return $a; }
class DM { #[\Deprecated] function m(){ return 'm'; } #[\Deprecated("s")] static function s(){ return 's'; } }
class SL { public $a; public $b; function __construct(){ $this->a=[1]; $this->b=&$this->a; } function __sleep(){ return ['a','b']; } }
t(1,function(){ $w=new W; $w->fs=1; return $w->fs; });
t(2,function(){ $w=new W; $w->nf=3; return $w->nf; });
t(3,function(){ $w=new W(2); return $w->p; });
t(4,function(){ $w=new W; $w->sf=7; return $w->sf; });
t(5,function(){ return wf(1,2); });
t(6,function(){ $w=new W; $r=&$w->fs; $r=5; return $w->fs; });
t(7,function(){ $w=new W; $w->fs+=1; return $w->fs; });
t(8,function(){ $w=new W; $w->nf=1; $w->nf++; return $w->nf; });
t(9,function(){ return Z::from(value:2)->name; });
t(10,function(){ return Z::tryFrom(...['value'=>9]); });
t(11,function(){ return Z::from(...['value'=>1],...[2])->name; });
t(12,function(){ return call_user_func_array([Z::class,'from'],['value'=>1,'x'=>2]); });
t(13,function(){ return old(); });
t(14,function(){ return old(a:3); });
t(15,function(){ return (new DM)->m().DM::s(); });
t(16,function(){ return array_map('old',[1,2]); });
t(17,function(){ $f=old(...); return $f(4); });
t(18,function(){ return call_user_func_array([new DM,'m'],[]); });
t(19,function(){ $u=unserialize(serialize(new SL)); $u->a[]=2; return $u->b; });
t(20,function(){ $a=new ArrayObject([1,2],ArrayObject::ARRAY_AS_PROPS); return [count($a),$a->getFlags()]; });
t(21,function(){ return new ArrayObject(5); });
t(22,function(){ return count(new ArrayObject(flags:0,array:[1,2,3])); });
t(23,function(){ return get_class((new ArrayObject([1],0,'ArrayIterator'))->getIterator()); });
t(24,function(){ return new ArrayObject([],0,'stdClass'); });
t(25,function(){ class_exists('A1') || eval('class A1 { function m(){ return static::class; } static function mk(){ return static::m(...); } function g(){ return get_class(); } } class B1 extends A1 { function c(){ return A1::m(); } }'); return [(new B1)->c(), (new B1)->g(), @(new B1)->mk()()]; });
t(26,function(){ $f=static fn()=>isset($this); return (new ReflectionFunction($f))->isStatic(); });
t(27,function(){ $c=function(){ return 1; }; return @$c->bindTo(new ArrayObject, 'ArrayObject'); });
t(28,function(){ $c=fn()=>get_class($this); return $c->call(new ArrayObject); });
t(29,function(){ $m=(new ReflectionClass('DM'))->getMethod('m')->getClosure(new DM); return $m(); });
t(30,function(){ return (new ReflectionMethod('\\DM','s'))->invoke(null); });
t(31,function(){ return wf(...['b'=>1,'a'=>2]); });
t(32,function(){ $f=fn(int &...$r)=>$r; $a='5'; try { return $f($a); } finally { echo gettype($a); } });
