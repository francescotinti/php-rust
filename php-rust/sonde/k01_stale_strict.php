<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}
class A { public float|string $fs="5"; public self|float|null $af=null; public string $s="s"; public int $i=1; public ?A $o=null; public array $arr=[]; public $any=null; }
function mk(){ $a=new A; $a->o=new A; $a->o->o=new A; return $a; }
class H implements ArrayAccess { public $d=[]; function offsetExists($k):bool{return isset($this->d[$k]);} function offsetGet($k):mixed{return $this->d[$k];} function offsetSet($k,$v):void{ if($k===null)$this->d[]=$v; else $this->d[$k]=$v;} function offsetUnset($k):void{unset($this->d[$k]);} }

class R1 { public function __construct(public readonly float|string $r="r"){} }
function stale(){ $x=new A; try{ $x->fs++; }catch(\TypeError $e){ return "left"; } return "none"; }
function stale2(){ $x=new A; $x->fs="8"; try{ $x->fs+=1; }catch(\TypeError $e){ return "left"; } return "none"; }
t(function(){ $b=new A; $st=stale(); $e=fail(function() use($b){ $b->s=5; }); return d($st,$e,$b->s); });
t(function(){ $b=new A; $st=stale(); $e=fail(function() use($b){ $b->i="x"; }); return d($st,$e,$b->i); });
t(function(){ $b=new A; $st=stale(); $b->fs=9; return d($st,$b->fs); });
t(function(){ $b=new A; $st=stale(); $b->af=9; return d($st,$b->af); });
t(function(){ $b=new R1; $st=stale(); $e=fail(function() use($b){ $b->r=5; }); return d($st,$e,$b->r); });
t(function(){ $b=new A; $b->s=&$b->fs; $st=stale(); $e=fail(function() use($b){ $b->fs=7; }); return d($st,$e,$b->s,$b->fs); });
t(function(){ $b=new A; $st=stale(); $e=fail(function() use($b){ $b->i=1.5; }); return d($st,$e,$b->i); });
t(function(){ $b=new A; $st=stale(); $e=fail(function() use($b){ $b->o=5; }); return d($st,$e,$b->o); });
t(function(){ $b=new A; $st=stale(); $e=fail(function() use($b){ $b->arr=5; }); return d($st,$e,$b->arr); });
t(function(){ $b=mk(); $st=stale(); $e=fail(function() use($b){ $b->o->s=5; }); return d($st,$e,$b->o->s); });
t(function(){ $b=mk(); $st=stale2(); $e=fail(function() use($b){ $b->o->o->i=true; }); return d($st,$e,$b->o->o->i); });
t(function(){ $b=mk(); $st=stale(); $n='s'; $e=fail(function() use($b,$n){ $b->$n=5; }); return d($st,$e,$b->s); });
t(function(){ $b=mk(); $st=stale(); $b->any=5; $b->zz=5; return d($st,$b->any,$b->zz); });
t(function(){ $b=new A; $st=stale(); $e=fail(function() use($b){ $b->fs=null; }); $e2=fail(function() use($b){ $b->s=6; }); return d($st,$e,$e2,$b->fs,$b->s); });
t(function(){ $b=new A; $e=fail(function() use($b){ $b->fs=[]; }); $b->af=3; $e2=fail(function() use($b){ $b->i=7.0; }); return d($e,$e2,$b); });
t(function(){ $b=new A; $st=stale(); $e=fail(function() use($b){ $b->af="x"; }); $e2=fail(function() use($b){ $b->af=true; }); return d($st,$e,$e2,$b->af); });
t(function(){ $b=new A; $st=stale(); $b->af=PHP_INT_MAX; $b->fs=-0; return d($st,$b->af,$b->fs); });
t(function(){ $b=new A; $r=[]; for($i=0;$i<4;$i++){ stale(); $r[]=fail(function() use($b,$i){ if($i%2) $b->s=$i; else $b->fs=$i; }); } return d($r,$b->fs,$b->s); });
