<?php
declare(strict_types=1);
class A{}
class P{ public float|string $c="c"; public ?float $nf=null; public float $f=1.5; public A|float|null $u=null; public readonly float|string $ro;
  public float|string $h="h"{set{$this->h=$value;}} public float|string $ht="t"{set(float|string $value){$this->ht=$value;}}
  public private(set) float|string $ps="p"; public array $arr=[]; public ?P $o=null; static float|string $s="s";
  function w($n,$v){ $this->$n=$v; return $this->$n; } function init($v){ $this->ro=$v; return $this->ro; } }
function t($n,$f){ echo "#$n "; try { var_dump($f()); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
t(1,function(){ $o=new P; $o->c=5; return $o->c; });
t(2,function(){ $o=new P; $o->nf=5; return $o->nf; });
t(3,function(){ $o=new P; $o->u=5; return $o->u; });
t(4,function(){ $o=new P; $o->h=5; return $o->h; });
t(5,function(){ $o=new P; $o->ht=5; return $o->ht; });
t(6,function(){ $o=new P; return $o->init(5); });
t(7,function(){ $o=new P; $o->ps=5; return $o->ps; });
t(8,function(){ $o=new P; return $o->w('ps',5); });
t(9,function(){ $o=new P; $r=&$o->c; $o->c=5; return $o->c; });
t(10,function(){ $o=new P; $r=&$o->c; $r=5; return $o->c; });
t(11,function(){ $o=new P; $o->o=new P; $o->o->c=5; return $o->o->c; });
t(12,function(){ $o=new P; $w=[$o]; $w[0]->c=5; return $o->c; });
t(13,function(){ $o=new P; $n='c'; $o->$n=5; return $o->c; });
t(14,function(){ P::$s=5; return P::$s; });
t(15,function(){ $o=new P; $o->c+=5; return $o->c; });
t(16,function(){ $o=new P; $o->f=5; $o->f++; return $o->f; });
t(17,function(){ $o=new P; $o->c=true; return $o->c; });
t(18,function(){ $o=new P; $o->f="5"; return $o->f; });
t(19,function(){ $o=new P; $o->o=new P; $o->o->h=5; return $o->o->h; });
t(20,function(){ $o=new P; $w=new stdClass; $w->o=$o; $w->o->ht=5; return $o->ht; });
t(21,function(){ $o=new P; foreach([5] as $o->c){} return $o->c; });
t(22,function(){ $o=new P; [$o->c,$o->h]=[5,6]; return [$o->c,$o->h]; });
t(23,function(){ $o=new P; $r=&$o->h; $o->h=5; return $o->h; });
t(24,function(){ $o=new P; $o->o=new P; $o->o->ps=5; return $o->o->ps; });
