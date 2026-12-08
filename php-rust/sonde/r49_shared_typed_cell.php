<?php
declare(strict_types=1);
class A { public float|string $fs="5"; public string $s="s"; public ?A $o=null;
 function link(){ $this->s=&$this->fs; return $this; } function w($v){ $this->fs=$v; } }
function t($n,$f){ echo "#$n "; try { var_dump($f()); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
t(1,function(){ $a=(new A)->link(); $a->fs=5; return [$a->fs,$a->s]; });
t(2,function(){ $a=(new A)->link(); $a->w(5); return [$a->fs,$a->s]; });
t(3,function(){ $a=new A; $a->s=&$a->fs; $a->fs=5; return [$a->fs,$a->s]; });
t(4,function(){ $a=new A; $a->s=&$a->fs; $r=&$a->fs; $r=5; return [$a->fs,$a->s]; });
t(5,function(){ $a=new A; $a->o=(new A)->link(); $a->o->fs=5; return [$a->o->fs,$a->o->s]; });
t(6,function(){ $a=(new A)->link(); $a->fs=5.5; return [$a->fs,$a->s]; });
t(7,function(){ $a=(new A)->link(); $a->s=5; return [$a->fs,$a->s]; });
t(8,function(){ $a=(new A)->link(); $n='fs'; $a->$n=5; return [$a->fs,$a->s]; });
