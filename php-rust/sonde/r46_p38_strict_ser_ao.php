<?php declare(strict_types=1);
function t($n,$f){ echo "#$n "; try { $r=$f(); } catch(Throwable $x){ $r=get_class($x).':'.$x->getMessage(); } echo '|',is_scalar($r)||$r===null?var_export($r,true):(is_array($r)?json_encode($r):get_class($r)),"\n"; }
set_error_handler(function($n,$s,$f,$l){ echo '[',$n,':',substr($s,0,40),']'; return true; });
class A { public float|string $fs=1.5; public ?float $nf=null; public self|float $sf=0.0; public int|float $if=1; public readonly float|bool $ro; public float $h { set(float|int $v){ $this->h=(float)$v; } }
 function __construct(public float|string|null $p=null){ } function setRo($v){ $this->ro=$v; return $this->ro; } static float|string $st='s'; }
function pf(float|string $a){ return $a; } function pn(?float $a){ return $a; } function pd(float|string $a=5){ return $a; } function pr(float|string &$a){ $a=7; return $a; } function rt($v): float|string { return $v; }
t(1,fn()=>pf(5)); t(2,fn()=>pn(5)); t(3,fn()=>pd()); t(4,function(){ $v=3; pr($v); return $v; }); t(5,fn()=>rt(4));
t(6,function(){ $a=new A; $a->fs=3; return $a->fs; }); t(7,function(){ $a=new A; $a->nf=3; return $a->nf; }); t(8,function(){ $a=new A; $a->sf=3; return $a->sf; });
t(9,function(){ $a=new A; $a->if=3; return $a->if; }); t(10,fn()=>(new A)->setRo(4)); t(11,function(){ $a=new A; $a->h=4; return $a->h; });
t(12,fn()=>(new A(6))->p); t(13,function(){ $a=new A; $r=&$a->fs; $r=9; return $a->fs; }); t(14,function(){ $a=new A; $a->fs+=1; return $a->fs; });
t(15,function(){ $a=new A; $a->fs++; return $a->fs; }); t(16,function(){ $a=new A; $n='fs'; $a->$n=2; return $a->$n; }); t(17,function(){ A::$st=3; return A::$st; });
t(18,function(){ $a=new A; $a->fs='x'; $a->fs=true; return $a->fs; }); t(19,function(){ $a=new A; $a->nf='1'; return $a->nf; }); t(20,fn()=>pf(null));
t(21,function(){ $a=new A; [$a->fs,$a->nf]=[1,2]; return [$a->fs,$a->nf]; }); t(22,function(){ $a=new A; foreach([4] as $a->fs){} return $a->fs; });
class S1 { public $a; public $b; function __sleep(){ return ['a','b']; } } class S2 { public $a; public $b; function __serialize(): array { return ['a'=>$this->a,'b'=>$this->b]; } function __unserialize(array $d): void { $this->a=$d['a']; $this->b=$d['b']; } }
t(23,function(){ $o=new S1; $x=new stdClass; $o->a=$x; $o->b=$x; return serialize($o); });
t(24,function(){ $o=new S1; $v=[1]; $o->a=&$v; $o->b=&$v; $u=unserialize(serialize($o)); $u->a[]=2; return [serialize($o), $u->b]; });
t(25,function(){ $o=new S2; $x=new stdClass; $o->a=$x; $o->b=[$x,$x]; $u=unserialize(serialize($o)); return [serialize($o), $u->a===$u->b[1]]; });
t(26,function(){ $o=new S1; $o->a=$o; $o->b=[$o]; return serialize($o); });
t(27,fn()=>count(new ArrayObject([1,2], ArrayObject::ARRAY_AS_PROPS, 'ArrayIterator')));
t(28,fn()=>new ArrayObject([1], 0, 'stdClass'));
t(29,fn()=>new ArrayObject(5));
t(30,fn()=>new ArrayObject([], 'x'));
t(31,fn()=>(new ArrayObject(iteratorClass:'ArrayIterator', array:['k'=>1]))->getArrayCopy());
t(32,function(){ $o=new ArrayObject(['a'=>1]); $u=unserialize(serialize($o)); return [$u->getArrayCopy(), $u->getFlags(), count(clone $u)]; });
t(33,fn()=>iterator_to_array((new ArrayObject([3,4]))->getIterator()));
echo "#34 end\n";
