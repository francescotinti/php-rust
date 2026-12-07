<?php
function t($n,$f){ echo "#$n "; try { $r=$f(); echo is_string($r)?$r:json_encode($r); } catch(Throwable $x){ echo get_class($x),':',$x->getMessage(),'@',$x->getLine(); } echo "\n"; }

class TP { public float|string $fs=1.5; public ?float $nf=null; public int|float $if=0; public readonly int $ro; function __construct(){ $this->ro=1; } }
t(1,function(){ $o=new TP; $o->fs=5; $o->nf=3; $o->if='1.5'; return [gettype($o->fs),gettype($o->nf),gettype($o->if)]; });
t(2,function(){ $o=new TP; try { $o->ro=2; } catch(Error $e){ return $e->getMessage(); } });
t(3,function(){ $f=function(int|float $x){ return gettype($x); }; return [$f('1e2'),$f('5'),$f(' 5'),$f('1.0')]; });
t(4,function(){ $f=function(int ...$r){ return $r; }; return $f(...['a'=>'1','b'=>2]); });
t(5,function(){ $f=function(int &...$r){ foreach($r as &$x) $x++; }; $a='1'; $b=2; $f($a,$b); return [$a,$b]; });
t(6,function(){ $f=function($a,...$r){ return func_get_args(); }; return $f(1,2,...['x'=>3]); });
t(7,function(){ $f=function($a,$b=2,...$r){ return [$a,$b,$r]; }; return $f(...[1],...['b'=>5]); });
t(8,function(){ $f=function($a,$b=2){ return [$a,$b]; }; try { return $f(...['b'=>1],...[2]); } catch(Error $e){ return $e->getMessage(); } });
t(9,function(){ $o=new ArrayObject([1,2],ArrayObject::ARRAY_AS_PROPS); return [count($o),$o->getFlags()]; });
t(10,function(){ try { new ArrayObject([], 0, 'stdClass'); } catch(TypeError $e){ return $e->getMessage(); } });
enum Z:int { case A=1; case B=2; static function f(){ return self::from(2)->name; } }
t(11,fn()=>[Z::from(1)->name,Z::tryFrom(9),Z::f(),Z::from(value: 2)->name]);
t(12,function(){ try { return Z::from(v:1); } catch(Error $e){ return $e->getMessage(); } });
class GC1 { function a(){ return get_class(); } static function sm(){ return static::class; } function im(){ return static::class; } function cl(){ return fn()=>static::class; } }
class GC2 extends GC1 { function t(){ return [GC1::im(), parent::im(), GC1::sm(), ($this->cl())()]; } }
t(13,function(){ set_error_handler(fn()=>true); try { return [(new GC2)->a(),(new GC2)->t()]; } finally { restore_error_handler(); } });
t(14,function(){ $c=function(){ return get_class($this); }; $b=Closure::bind($c,new GC2,GC1::class); return $b(); });
t(15,function(){ $c=static fn()=>isset($this)?'t':'n'; return 'skip'; });
t(16,function(){ set_error_handler(function($n,$s){ echo "[$s]"; return true; }); try { $c=static function(){ return 1; }; $r=$c->bindTo(new GC1); return var_export($r,true); } finally { restore_error_handler(); } });
t(17,function(){ set_error_handler(function($n,$s){ echo "[$s]"; return true; }); try { $c=function(){ return 1; }; $r=@Closure::bind($c,null,'ArrayObject'); $r2=Closure::bind($c,null,'ArrayObject'); return var_export($r,true).var_export($r2,true); } finally { restore_error_handler(); } });
class MC { private function p(){ return 'p'; } function mk(){ return $this->p(...); } static function st(){ return 'st'; } function mk2(){ return self::st(...); } function __call($n,$a){ return "call:$n"; } }
t(18,function(){ $o=new MC; return [($o->mk())(),($o->mk2())(),$o->nope(...)(),(new ReflectionMethod('MC','p'))->getClosure($o)()]; });
t(19,function(){ $m=new ReflectionMethod('\\MC','st'); return [$m->class,$m->getClosure()()]; });
t(20,function(){ $o=new MC; $c=$o->mk(); set_error_handler(function($n,$s){ echo "[$s]"; return true; }); try { $r=$c->bindTo(new stdClass); return var_export($r,true); } finally { restore_error_handler(); } });
class SL { public $a; public $b; function __construct(){ $x=[1]; $this->a=&$x; $this->b=&$x; } function __sleep(){ return ['a','b']; } }
t(21,function(){ $u=unserialize(serialize(new SL)); $u->a[]=2; return [serialize(new SL),count($u->b)]; });
t(22,function(){ $f=function($a=1,$b){ return [$a,$b]; }; try { return $f(5); } catch(ArgumentCountError $e){ return $e->getMessage(); } });
t(23,function(){ $rf=new ReflectionFunction(function($a=1,$b){}); return [$rf->getNumberOfRequiredParameters(),$rf->getParameters()[0]->isOptional()]; });
t(24,function(){ $a=['k'=>1]; $f=function(&$k){ $k++; }; call_user_func_array($f,[&$a['k']]); return $a; });
t(25,function(){ $o=''; $h=function($tag,...$args) use(&$o){ $o.=$tag.count($args); }; foreach([[1],[1,2],[]] as $args){ call_user_func_array($h,array_merge(['t'],$args)); } return $o; });
t(26,function(){ $f=function(float|string $a=5){ return gettype($a); }; return [$f(),$f(3),$f('x')]; });
