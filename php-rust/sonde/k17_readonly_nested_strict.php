<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}
class A { public float|string $fs="5"; public self|float|null $af=null; public string $s="s"; public int $i=1; public ?A $o=null; public array $arr=[]; public $any=null; }
function mk(){ $a=new A; $a->o=new A; $a->o->o=new A; return $a; }
class H implements ArrayAccess { public $d=[]; function offsetExists($k):bool{return isset($this->d[$k]);} function offsetGet($k):mixed{return $this->d[$k];} function offsetSet($k,$v):void{ if($k===null)$this->d[]=$v; else $this->d[$k]=$v;} function offsetUnset($k):void{unset($this->d[$k]);} }

class RO { public function __construct(public readonly float|string $r="r", public readonly self|float|null $z=null, public readonly int $n=1){} }
class RO2 { public readonly float|string $r; public readonly self|float|null $z; function init($v){ $this->r=$v; $this->z=$v; return d($this); } }
class RO3 { public readonly float|string $r; public ?RO3 $o=null; public $arr=[]; function __construct($v=null){ if($v!==null) $this->r=$v; } function wn($v){ $this->o->r=$v; } function wa($v){ $this->arr[0]->r=$v; } function wd($v){ $n='r'; $this->o->$n=$v; } }
class PSet { public private(set) float|string $v="a"; public protected(set) self|float|null $z=null; }
class W { public $o; }
t(function(){ $w=new W; $w->o=new RO("a"); $e=fail(function() use($w){ $w->o->r=5; }); return d($e,$w->o->r); });
t(function(){ $o=new RO("a"); $e=fail(function() use($o){ $o->r=5; }); return d($e,$o->r); });
t(function(){ $w=new W; $w->o=new RO("a"); $e=fail(function() use($w){ $w->o->z=5; }); return d($e,$w->o->z); });
t(function(){ $w=new W; $w->o=new RO("a"); $e=fail(function() use($w){ $w->o->n=5; }); $e2=fail(function() use($w){ $w->o->r="b"; }); $e3=fail(function() use($w){ $w->o->r=1.5; }); return d($e,$e2,$e3,$w->o); });
t(function(){ $w=new W; $w->o=new RO2; $e=fail(function() use($w){ $w->o->r=5; }); return d($e,$w->o); });
t(function(){ $w=new W; $w->o=new RO2; $w->o->init("a"); $e=fail(function() use($w){ $w->o->r=5; }); $e2=fail(function() use($w){ $w->o->z=5; }); return d($e,$e2,$w->o); });
t(function(){ $w=new W; $w->o=new RO("a"); $n='r'; $e=fail(function() use($w,$n){ $w->o->$n=5; }); $o=$w->o; $e2=fail(function() use($o,$n){ $o->$n=5; }); return d($e,$e2,$w->o->r); });
t(function(){ $p=new RO3; $p->o=new RO3("a"); $e=fail(function() use($p){ $p->wn(5); }); return d($e,$p->o->r); });
t(function(){ $p=new RO3; $p->o=new RO3("a"); $e=fail(function() use($p){ $p->wd(5); }); return d($e,$p->o->r); });
t(function(){ $p=new RO3; $p->arr=[new RO3("a")]; $e=fail(function() use($p){ $p->wa(5); }); return d($e,$p->arr[0]->r); });
t(function(){ $p=new RO3; $p->o=new RO3; $p->wn(5); $e=fail(function() use($p){ $p->wn(6); }); return d($e,$p->o->r); });
t(function(){ $p=new RO3("a"); $e=fail(function() use($p){ (function(){ $this->r=5; })->call($p); }); return d($e,$p->r); });
t(function(){ $w=new W; $w->o=new PSet; $e=fail(function() use($w){ $w->o->v=5; }); $e2=fail(function() use($w){ $w->o->z=5; }); return d($e,$e2,$w->o); });
t(function(){ $o=new PSet; $e=fail(function() use($o){ $o->v=5; }); $e2=fail(function() use($o){ $o->z=5; }); return d($e,$e2,$o); });
t(function(){ $arr=[new RO("a")]; $e=fail(function() use($arr){ $arr[0]->r=5; }); $x=['k'=>['j'=>new RO("a")]]; $e2=fail(function() use($x){ $x['k']['j']->r=5; }); return d($e,$e2,$arr[0]->r,$x['k']['j']->r); });
t(function(){ $w=new W; $w->o=new RO("a"); $e=fail(function() use($w){ foreach([5] as $w->o->r){} }); $e2=fail(function() use($w){ [$w->o->r]=[6]; }); return d($e,$e2,$w->o->r); });
t(function(){ $w=new W; $w->o=new RO(1.5); $e=fail(function() use($w){ $w->o->r=5; }); $w2=new W; $w2->o=new W; $w2->o->o=new RO("a"); $e2=fail(function() use($w2){ $w2->o->o->r=5; }); return d($e,$e2,$w->o->r,$w2->o->o->r); });
t(function(){ $w=new W; $w->o=new RO("a"); $c=clone $w->o; $w->o=$c; $e=fail(function() use($w){ $w->o->r=5; }); return d($e,$c->r); });
t(function(){ $e0=fail(function(){ eval('readonly class RC1 { function __construct(public float|string $a="a"){} }'); }); $w=new W; $w->o=new RC1; $e=fail(function() use($w){ $w->o->a=5; }); $e2=fail(function() use($w){ $w->o->a="b"; }); return d($e0,$e,$e2,$w->o->a); });
