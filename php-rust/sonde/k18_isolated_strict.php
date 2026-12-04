<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}
class A { public float|string $fs="5"; public self|float|null $af=null; public string $s="s"; public int $i=1; public ?A $o=null; public array $arr=[]; public $any=null; }
function mk(){ $a=new A; $a->o=new A; $a->o->o=new A; return $a; }
class H implements ArrayAccess { public $d=[]; function offsetExists($k):bool{return isset($this->d[$k]);} function offsetGet($k):mixed{return $this->d[$k];} function offsetSet($k,$v):void{ if($k===null)$this->d[]=$v; else $this->d[$k]=$v;} function offsetUnset($k):void{unset($this->d[$k]);} }

trait T { public float|string $fs="5"; public self|float|null $af=null; }
class CT { use T; }
interface I1{} interface I2{}
function p1((I1&I2)|float $x){ return $x; } function p4(true|float $x){ return $x; } function p5(float|false|null $x=null){ return $x; } function p6(float|null|false $x){ return $x; }
class KC { public (I1&I2)|float|null $d=null; public true|float $tf=true; public false|float $ff=false; public float|null|false $nf=null; }
t(function(){ $o=new CT; $o->af=6; return d($o->af); });
t(function(){ $o=new CT; $o->fs=6; return d($o->fs); });
t(function(){ $w=new stdClass; $w->o=new CT; $w->o->af=6; return d($w->o->af); });
t(function(){ return d(p1(5)); });
t(function(){ return d(p4(5)); });
t(function(){ return d(p5(5)); });
t(function(){ return d(p6(5)); });
t(function(){ $k=new KC; $k->d=5; return d($k->d); });
t(function(){ $k=new KC; $k->tf=5; return d($k->tf); });
t(function(){ $k=new KC; $k->ff=5; return d($k->ff); });
t(function(){ $k=new KC; $k->nf=5; return d($k->nf); });
t(function(){ $g=Closure::bind(function(self|float $x){ return $x; },null,A::class); return d($g(5)); });
t(function(){ $a=mk(); $x=$a->o->fs=5; return d($x,$a->o->fs); });
t(function(){ $a=mk(); $x=($a->fs=5); return d($x,$a->fs); });
t(function(){ $b=new A; $g=(function() use($b){ try{ yield 1; yield 2; } finally { $b->af=4; $b->any="fin"; } })(); $g->current(); unset($g); return d($b->af,$b->any); });
t(function(){ $g=(function(){ $h=new H; $m=new class { function __set($n,$v){ throw new LogicException("in-set"); } }; $h[0]=$m; try{ $h[0]->zz=1; }catch(\LogicException $e){ yield $e->getMessage(); } yield 2; })(); $x=$g->current(); $b=new A; $b->af=6; unset($g); $b->fs=5; return d($x,$b->af,$b->fs); });
t(function(){ $h=new H; $m=new class { public $side; function __set($n,$v){ $this->side->fs=5; $c=new A; $c->af=6; $this->side->any=d($c->af); } }; $m->side=new A; $h[0]=$m; $e=fail(function() use($h){ $h[0]->zz=1; }); return d($e,$m->side->fs,$m->side->any); });
