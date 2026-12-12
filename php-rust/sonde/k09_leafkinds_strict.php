<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}
class A { public float|string $fs="5"; public self|float|null $af=null; public string $s="s"; public int $i=1; public ?A $o=null; public array $arr=[]; public $any=null; }
function mk(){ $a=new A; $a->o=new A; $a->o->o=new A; return $a; }
class H implements ArrayAccess { public $d=[]; function offsetExists($k):bool{return isset($this->d[$k]);} function offsetGet($k):mixed{return $this->d[$k];} function offsetSet($k,$v):void{ if($k===null)$this->d[]=$v; else $this->d[$k]=$v;} function offsetUnset($k):void{unset($this->d[$k]);} }

class RO { public function __construct(public readonly float|string $r="r"){} function w($v){ $this->r=$v; } }
class RO2 { public readonly float|string $r; public readonly self|float|null $z; function init($v){ $this->r=$v; $this->z=$v; return d($this); } }
class Un { public float|string $u; public self|float|null $au; private float|string $pv="p"; protected float|string $pt="t"; }
class Hk { public float|string $h="h" { set(float|string $v){ $this->h=$v; } } public float|string $h2="x" { set => $value; } public float|string $h3="y" { get => $this->h3; } public float|string $h4="z" { set(int|float|string $v){ $this->h4=$v; } } public string $hs="s" { set(float|string $v){ $this->hs=$v; } } }
class W { public $o; public ?Un $u=null; }
t(function(){ $w=new W; $w->o=new RO; $e=fail(function() use($w){ $w->o->r=5; }); $e2=fail(function() use($w){ $w->o->w(5); }); $o=new RO(5); return d($e,$e2,$w->o->r,$o->r); });
t(function(){ $w=new W; $w->o=new RO2; $e=fail(function() use($w){ $w->o->r=5; }); $r=$w->o->init(5); $e2=fail(function() use($w){ $w->o->init(6); }); return d($e,$r,$e2); });
t(function(){ $o=new RO2; $e=fail(function() use($o){ $o->r=5; }); $e2=fail(function() use($o){ $o->z="x"; }); return d($e,$e2,$o); });
t(function(){ $w=new W; $w->o=new Un; $w->o->u=5; $w->o->au=6; $w->u=new Un; $w->u->u=7; return d($w->o,$w->u->u); });
t(function(){ $w=new W; $w->o=new Un; $e=fail(function() use($w){ $w->o->pv=5; }); $e2=fail(function() use($w){ $w->o->pt=5; }); $o=new Un; $e3=fail(function() use($o){ $o->pv=5; }); return d($e,$e2,$e3,$w->o); });
t(function(){ $o=new Un; $e=fail(function() use($o){ return $o->u; }); $o->u=5; $e2=fail(function() use($o){ $o->u=[]; }); return d($e,$e2,$o->u); });
t(function(){ $k=new Hk; $k->h=5; $k->h2=5; $k->h3=5; return d($k->h,$k->h2,$k->h3); });
t(function(){ $k=new Hk; $e=fail(function() use($k){ $k->h4=5; }); $e2=fail(function() use($k){ $k->hs=5; }); $e3=fail(function() use($k){ $k->hs=5.5; }); return d($e,$e2,$e3,$k->h4,$k->hs); });
t(function(){ $w=new W; $w->o=new Hk; $w->o->h=5; $w->o->h2=6; $w->o->h3=7; return d($w->o->h,$w->o->h2,$w->o->h3); });
t(function(){ $w=new W; $w->o=new Hk; $e=fail(function() use($w){ $w->o->h=[]; }); $e2=fail(function() use($w){ $w->o->h2=null; }); $e3=fail(function() use($w){ $w->o->hs=5; }); return d($e,$e2,$e3,$w->o->h,$w->o->hs); });
t(function(){ $w=new W; $w->o=(new ReflectionClass(A::class))->newLazyGhost(function($o){ $o->s="init"; }); $w->o->fs=5; $w->o->af=6; return d($w->o->fs,$w->o->af,$w->o->s); });
t(function(){ $g=(new ReflectionClass(A::class))->newLazyGhost(function($o){ $o->s="init"; $o->fs=3; }); $g->fs=5; $e=fail(function() use($g){ $g->s=5; }); return d($g->fs,$e,$g->s); });
t(function(){ $real=new A; $real->s=&$real->fs; $p=(new ReflectionClass(A::class))->newLazyProxy(function() use($real){ return $real; }); $e=fail(function() use($p){ $p->fs=5; }); $e2=fail(function() use($p){ $p->af=6; }); return d($e,$e2,$real->s,$real->fs,$real->af); });
t(function(){ $real=new A; $real->s=&$real->fs; $p=(new ReflectionClass(A::class))->newLazyProxy(function() use($real){ return $real; }); $w=new W; $w->o=$p; $e=fail(function() use($w){ $w->o->fs=5; }); $n='fs'; $e2=fail(function() use($p,$n){ $p->$n=5; }); return d($e,$e2,$real->s,$real->fs); });
t(function(){ $real=new A; $p=(new ReflectionClass(A::class))->newLazyProxy(function() use($real){ return $real; }); $p->fs=5; $w=new W; $w->o=$p; $w->o->af=6; return d($real->fs,$real->af); });
t(function(){ $a=mk(); unset($a->fs,$a->o->af); $a->fs=5; $a->o->af=6; unset($a->o->fs); $a->o->fs=7; return d($a->fs,$a->o->af,$a->o->fs); });
t(function(){ $a=new A; $ao=@new ArrayObject($a); $e=fail(function() use($ao){ $ao['fs']=5; }); $e2=fail(function() use($ao){ $ao['s']=5; }); return d($e,$e2,$a->fs,$a->s); });
t(function(){ $a=new A; $e=fail(function() use($a){ foreach($a as $k=>&$v){ if($k==='fs') $v=5; } }); return d($e,$a->fs); });
t(function(){ $a=new A; $rp=new ReflectionProperty(A::class,'fs'); $e=fail(function() use($a,$rp){ $rp->setValue($a,5); }); $e2=fail(function() use($a){ (function(){ $this->af=6; })->call($a); }); return d($e,$e2,$a->fs,$a->af); });
