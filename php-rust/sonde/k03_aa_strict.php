<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}
class A { public float|string $fs="5"; public self|float|null $af=null; public string $s="s"; public int $i=1; public ?A $o=null; public array $arr=[]; public $any=null; }
function mk(){ $a=new A; $a->o=new A; $a->o->o=new A; return $a; }
class H implements ArrayAccess { public $d=[]; function offsetExists($k):bool{return isset($this->d[$k]);} function offsetGet($k):mixed{return $this->d[$k];} function offsetSet($k,$v):void{ if($k===null)$this->d[]=$v; else $this->d[$k]=$v;} function offsetUnset($k):void{unset($this->d[$k]);} }

class HT extends H { function offsetGet($k):mixed{ if($k==='boom') throw new RuntimeException("get-boom"); return parent::offsetGet($k);} }
class HSide extends H { public $side; function offsetGet($k):mixed{ $this->side->fs=7; $this->side->af=8; return parent::offsetGet($k);} }
class Mg { public $side; public $log=[]; function __set($n,$v){ $this->log[]=d($n,$v); if($n==='boom') throw new RuntimeException("set-boom"); if($this->side){ try{ $this->side->af=5; }catch(\TypeError $e){ $this->log[]="TE"; } } } }
t(function(){ $h=new H; $h[0]=new A; $e=fail(function() use($h){ $h[0]->fs=5; }); $e2=fail(function() use($h){ $h[0]->af=6; }); $b=new A; $b->fs=5; $b->af=6; return d($e,$e2,$h[0]->fs,$h[0]->af,$b->fs,$b->af); });
t(function(){ $h=new ArrayObject([new A]); $e=fail(function() use($h){ $h[0]->fs=5; }); $e2=fail(function() use($h){ $h[0]->af=6; }); $b=new A; $b->fs=5; return d($e,$e2,$h[0]->fs,$h[0]->af,$b->fs); });
t(function(){ $h=new SplFixedArray(2); $h[1]=new A; $e=fail(function() use($h){ $h[1]->fs=5; }); $e2=fail(function() use($h){ $h[1]->af=6; }); $b=new A; $b->af=6; return d($e,$e2,$h[1]->fs,$h[1]->af,$b->af); });
t(function(){ $h=new SplObjectStorage; $k=new stdClass; $h[$k]=new A; $e=fail(function() use($h,$k){ $h[$k]->fs=5; }); $e2=fail(function() use($h,$k){ $h[$k]->af=6; }); return d($e,$e2,$h[$k]->fs,$h[$k]->af); });
t(function(){ $h=new ArrayIterator(['a'=>new A]); $e=fail(function() use($h){ $h['a']->af=6; }); $l=new SplDoublyLinkedList; $l->push(new A); $e2=fail(function() use($l){ $l[0]->af=6; }); return d($e,$e2,$h['a']->af,$l[0]->af); });
t(function(){ $h=new HT; $h[0]=new A; $e=fail(function() use($h){ $h['boom']->fs=5; }); $b=new A; $b->fs=5; $b->o=new A; $b->o->af=6; return d($e,$b->fs,$b->o->af); });
t(function(){ $h=new HSide; $h->side=new A; $h[0]=new A; $e=fail(function() use($h){ $h[0]->s="x"; }); return d($e,$h->side->fs,$h->side->af,$h[0]->s); });
t(function(){ $h=new H; $side=new A; $m=new Mg; $m->side=$side; $h[0]=$m; $e=fail(function() use($h){ $h[0]->zz=1; }); $b=new A; $b->af=6; return d($e,$m->log,$side->af,$b->af); });
t(function(){ $h=new H; $m=new Mg; $h[0]=$m; $e=fail(function() use($h){ $h[0]->boom=1; }); $b=new A; $b->af=6; $b->fs=5; $c=mk(); $c->o->af=6; return d($e,$b->af,$b->fs,$c->o->af); });
t(function(){ $a=mk(); $a->any=new H; $a->any[0]=new A; $e=fail(function() use($a){ $a->any[0]->af=6; }); $a->o->af=6; return d($e,$a->any[0]->af,$a->o->af); });
t(function(){ $a=mk(); $a->any=new H; $a->any[0]=new A; $a->any[0]->o=new A; $e=fail(function() use($a){ $a->any[0]->o->af=6; }); return d($e,$a->any[0]->o->af); });
t(function(){ $h=new H; $h[0]=[new A]; $e=fail(function() use($h){ $h[0][0]->af=6; }); return d($e,$h[0][0]->af); });
t(function(){ $h=new H; $h[0]=new A; $o=$h[0]; $o->af=6; $o->fs=5; return d($h[0]->af,$h[0]->fs); });
t(function(){ $h=new H; $h[0]=new A; $h[0]->s=&$h[0]->fs; $e=fail(function() use($h){ $h[0]->fs=5; }); return d($e,$h[0]->s); });
t(function(){ $h=new H; $h[0]=new A; $e=[]; foreach(["x",1.5,[1],true] as $v){ $e[]=fail(function() use($h,$v){ $h[0]->fs=$v; }); $e[]=fail(function() use($h,$v){ $h[0]->s=$v; }); } return d($e,$h[0]->fs,$h[0]->s); });
t(function(){ $h=new H; $side=new A; $m=new Mg; $m->side=$side; $a=mk(); $a->any=$m; $a->any->zz=1; $a->o->any=$m; $a->o->any->yy=5; return d($m->log,$side->af); });
t(function(){ $f=new Fiber(function(){ $h=new H; $m=new class { function __set($n,$v){ Fiber::suspend(1); } }; $h[0]=$m; $h[0]->zz=1; return 2; }); $f->start(); $b=new A; $e=fail(function() use($b){ $b->af=6; $b->fs=5; }); $f->resume(); return d($e,$b->af,$b->fs,$f->getReturn()); });
t(function(){ $g=(function(){ $h=new H; $m=new class { function __set($n,$v){ throw new LogicException("in-set"); } }; $h[0]=$m; try{ $h[0]->zz=1; }catch(\LogicException $e){ yield $e->getMessage(); } yield 2; })(); $x=$g->current(); $b=new A; $b->af=6; unset($g); $b->fs=5; return d($x,$b->af,$b->fs); });
