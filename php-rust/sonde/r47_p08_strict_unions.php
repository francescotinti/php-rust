<?php declare(strict_types=1);
function t($n,$f){ echo "#$n "; try { $r=$f(); var_dump($r); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
class P { public float|string $fs=1.5; public ?float $nf=null; public int|float $if=1; public float|bool $fb=false; public self|float $sf=0.5; public readonly float|string $ro;
  function __construct(public float|null|array $pr=2){ } function setro($v){ $this->ro=$v; return $this->ro; } }
function pf(float|string $a){ return $a; } function pd(float|string $a=7){ return $a; } function rf($v): float|string { return $v; }
function pv(float|string ...$a){ return $a; } function pr(float|string &$a){ return $a; }
t(1,fn()=>pf(5));
t(2,fn()=>pd());
t(3,fn()=>rf(5));
t(4,fn()=>pv(1,'a',2));
t(5,function(){ $x=5; pr($x); return $x; });
t(6,function(){ $p=new P; $p->fs=5; return $p->fs; });
t(7,function(){ $p=new P; $p->nf=5; return $p->nf; });
t(8,function(){ $p=new P; $p->if=5; return $p->if; });
t(9,function(){ $p=new P; $p->fb=5; return $p->fb; });
t(10,function(){ $p=new P; $p->sf=5; return $p->sf; });
t(11,function(){ $p=new P; return $p->pr; });
t(12,function(){ $p=new P(3); return $p->pr; });
t(13,function(){ $p=new P; return $p->setro(4); });
t(14,function(){ $p=new P; $r=&$p->fs; $r=5; return $p->fs; });
t(15,function(){ $p=new P; $p->fs++; return $p->fs; });
t(16,function(){ $p=new P; $p->fs=5; $p->fs+=1; return $p->fs; });
t(17,function(){ $p=new P; $n='fs'; $p->$n=9; return $p->$n; });
t(18,function(){ $p=new P; $p->nf=true; return $p->nf; });
t(19,function(){ $p=new P; $p->fs=null; return $p->fs; });
t(20,function(){ $p=new P; [$p->fs,$p->nf]=[1,2]; return [$p->fs,$p->nf]; });
t(21,function(){ $p=new P; foreach([3] as $p->fs){} return $p->fs; });
t(22,function(){ $p=unserialize(serialize(new P(5))); return $p->pr; });
t(23,function(){ $a=[1]; $o=new class($a){ function __construct(public array $a){} function __sleep(){ return ['a']; } }; $x=1; $o->a=[&$x,&$x]; $u=unserialize(serialize($o)); $u->a[0]=9; return $u->a; });
t(24,fn()=>array_map('pf',[1,'b']));
t(25,fn()=>call_user_func_array('pf',['a'=>3]));
t(26,fn()=>(fn(float|string $q)=>$q)(4));
echo "#27 end\n";
