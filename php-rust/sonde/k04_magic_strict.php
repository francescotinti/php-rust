<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}
class A { public float|string $fs="5"; public self|float|null $af=null; public string $s="s"; public int $i=1; public ?A $o=null; public array $arr=[]; public $any=null; }
function mk(){ $a=new A; $a->o=new A; $a->o->o=new A; return $a; }
class H implements ArrayAccess { public $d=[]; function offsetExists($k):bool{return isset($this->d[$k]);} function offsetGet($k):mixed{return $this->d[$k];} function offsetSet($k,$v):void{ if($k===null)$this->d[]=$v; else $this->d[$k]=$v;} function offsetUnset($k):void{unset($this->d[$k]);} }

class MS { public float|string $fs="5"; private float|string $pv="p"; protected self|float|null $pt=null; public $log=[];
 function __set($n,$v){ $this->log[]=d($n,$v); if($n==='pv'||$n==='pt'||$n==='fs') $this->$n=$v; }
 function __get($n){ $this->log[]="get $n"; return $this->$n ?? null; }
 function st(){ return d($this->fs,$this->pv,$this->pt,$this->log); } }
class MG { public $store; public $n=0; function __construct(){ $this->store=new A; } function __get($k){ $this->n++; if($k==='five'){ $x=new A; try{ $x->fs++; }catch(\TypeError $e){} return 5; } return $this->store; } }
class MT { function __set($n,$v){ throw new DomainException("no $n"); } }
t(function(){ $m=new MS; $m->fs=5; return $m->st(); });
t(function(){ $m=new MS; unset($m->fs); $m->fs=5; return $m->st(); });
t(function(){ $m=new MS; $m->pv=5; return $m->st(); });
t(function(){ $m=new MS; $m->pt=5; return $m->st(); });
t(function(){ $m=new MS; $e=fail(function() use($m){ $m->pt="x"; }); $e2=fail(function() use($m){ $m->pv=[1]; }); return d($e,$e2,$m->st()); });
t(function(){ $a=mk(); $a->any=new MS; $a->any->pv=5; $a->any->fs=6; $a->any->pt=7; return $a->any->st(); });
t(function(){ $a=mk(); $a->any=new MS; $a->any->nope=5; $a->o->any=new MS; $a->o->any->pv=8; return d($a->any->st(),$a->o->any->st()); });
t(function(){ $g=new MG; $g->x->fs=5; $g->y->af=6; return d($g->store->fs,$g->store->af,$g->n); });
t(function(){ $g=new MG; $g->x->o=new A; $g->x->o->fs=5; $g->x->o->af=6; return d($g->store->o->fs,$g->store->o->af); });
t(function(){ $g=new MG; $b=new A; $b->fs=$g->five; $b->af=$g->five; $e=fail(function() use($b,$g){ $b->s=$g->five; }); return d($b->fs,$b->af,$e,$b->s); });
t(function(){ $g=new MG; $b=mk(); $b->o->fs=$g->five; $e=fail(function() use($b,$g){ $b->o->i=(string)$g->five; }); $e2=fail(function() use($b,$g){ $b->o->s=$g->five; }); return d($b->o->fs,$e,$e2,$b->o->s); });
t(function(){ $m=new MT; $e=fail(function() use($m){ $m->zz=5; }); $b=new A; $b->fs=5; $a=mk(); $a->any=$m; $e2=fail(function() use($a){ $a->any->zz=5; }); $a->o->af=6; return d($e,$e2,$b->fs,$a->o->af); });
t(function(){ $g=new MG; $g->store->s=&$g->store->fs; $e=fail(function() use($g){ $g->x->fs=5; }); return d($e,$g->store->s); });
t(function(){ $m=new MS; $f=function($v){ $this->pv=$v; $this->pt=$v; }; $f->call($m,5); return $m->st(); });
t(function(){ $m=new MS; $f=Closure::bind(function($m,$v){ $m->pv=$v; },null,MS::class); $f($m,5); $e=fail(function() use($f,$m){ $f($m,null); }); return d($e,$m->st()); });
t(function(){ $o=new class { private float|string $x="x"; function __isset($n){ return true; } function __unset($n){ } function __get($n){ return 5; } function __set($n,$v){ $this->x=$v; } function g(){ return $this->x; } }; $o->x=5; $y=$o->x; return d($o->g(),$y); });
