<?php declare(strict_types=1);
$O=''; function e($s){ global $O; $O.=$s; }
function t($n,$f){ global $O; $O=''; echo "#$n "; try { $r=$f(); } catch(Throwable $x){ $r=get_class($x).':'.$x->getMessage(); } echo $O,'|',json_encode($r),"\n"; }
class W { public float|string $fs = 1.5; public ?float $nf = null; function __construct(public float|bool $p = 2){} }
function wf(float|string $a, A2|float|null $b = 3){ return [$a,$b]; } class A2 {}
t(1,fn()=>wf(1));
t(2,fn()=>wf(a: 4, b: 5));
t(3,function(){ $w=new W(7); $w->fs=3; $w->nf=4; return [$w->p,$w->fs,$w->nf, is_float($w->fs)]; });
t(4,fn()=>call_user_func_array('wf',['b'=>1,'a'=>2]));
t(5,function(){ $w=new W; $r=&$w->fs; $r=5; return $w->fs; });
t(6,function(){ $o=new stdClass; $a=[1]; $o->a=&$a; $o->b=&$a; $u=unserialize(serialize($o)); $u->a[]=2; return $u->b; });
t(7,function(){ $c=new class { public $x; public $y; function __sleep(){ return ['x','y']; } }; $v=[1]; $c->x=&$v; $c->y=&$v; $u=unserialize(serialize($c)); $u->x[]=9; return $u->y; });
t(8,function(){ $ao=new ArrayObject([1,2], ArrayObject::ARRAY_AS_PROPS); return [count($ao), $ao->getFlags()]; });
t(9,function(){ try { new ArrayObject([], 0, 'stdClass'); } catch(TypeError $x){ return 'TE'; } return 'ok'; });
t(10,function(){ return (new ReflectionMethod('\\W','__construct'))->getNumberOfParameters(); });
enum Z: int { case A=1; case B=2; static function mk(int $v){ return self::from(value: $v); } }
t(11,fn()=>Z::mk(2)->name);
t(12,fn()=>Z::tryFrom(value: 5));
class S1 { static function make(){ return static::class; } function inst(){ return S1::make().static::class.get_class(); } } class S2 extends S1 {}
t(13,fn()=>@(new S2)->inst());
t(14,function(){ $f=static fn()=>isset($this); return (new ReflectionFunction($f))->isStatic(); });
t(15,function(){ $o=new S2; $c=$o->inst(...); return [(new ReflectionFunction($c))->getClosureCalledClass()->name, $c()]; });
t(16,function(){ function &rr(array &$a){ return $a[0]; } $a=[1]; $x=&rr($a); $x=5; return $a; });
t(17,function(){ function va(int ...$r){ return func_get_args(); } return va(...[1,2], ...['k'=>3]); });
t(18,function(){ return array_map(fn(int|float $x)=>$x*2, [1,2.5]); });
