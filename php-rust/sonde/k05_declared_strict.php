<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}
class A { public float|string $fs="5"; public self|float|null $af=null; public string $s="s"; public int $i=1; public ?A $o=null; public array $arr=[]; public $any=null; }
function mk(){ $a=new A; $a->o=new A; $a->o->o=new A; return $a; }
class H implements ArrayAccess { public $d=[]; function offsetExists($k):bool{return isset($this->d[$k]);} function offsetGet($k):mixed{return $this->d[$k];} function offsetSet($k,$v):void{ if($k===null)$this->d[]=$v; else $this->d[$k]=$v;} function offsetUnset($k):void{unset($this->d[$k]);} }

trait T { public float|string $fs="5"; public self|float|null $af=null; private float|string $tp="t"; function wt($v){ $this->tp=$v; return $this->tp; } }
class CT { use T; } class CT2 extends CT {} class CT3 extends CT { use T; }
abstract class Ab { public float|string $fs="a"; protected float|string $pr="p"; abstract function f($v); }
class AbC extends Ab { function f($v){ $this->fs=$v; $this->pr=$v; return d($this->fs,$this->pr); } }
interface IP { public float|string $fs { get; set; } }
class CI implements IP { public float|string $fs="5"; }
class RP { public float|string $fs="p"; protected float|string $pr="p"; function wp($v){ $this->fs=$v; $this->pr=$v; return d($this); } }
class RC extends RP { public float|string $fs="c"; public float|string $pr="c"; }
class RD extends RP { }
class PP { function __construct(public float|string $fs="5", protected PP|float|null $z=null){} function g(){ return d($this); } function w($v){ $this->fs=$v; $this->z=$v; return $this->g(); } }
class PC extends PP { function __construct(public float|string $fs="6", protected PP|float|null $z=null, public float|bool $fb=false){ parent::__construct($fs,$z); } }
class PD extends PP { }
class LP { private float|string $x="p"; public string $y="y"; function sv($o,$v){ $o->x=$v; return d($o); } static function ss($o,$v){ $o->x=$v; return d($o); } }
class LK extends LP { function w($v){ $this->x=$v; return d($this); } }
class LK2 extends LP { public $x="pub"; }
class SP { public static float|string $sx="s"; public float|string $ix="i"; }
class_alias('A','AL');
t(function(){ $o=new CT; $o->fs=5; $o->af=6; return d($o->fs,$o->af,$o->wt(7)); });
t(function(){ $o=new CT2; $o->fs=5; $o->af=6; return d($o->fs,$o->af,$o->wt(7)); });
t(function(){ $o=new CT3; $e=fail(function() use($o){ $o->fs=5; }); $e2=fail(function() use($o){ $o->wt(7); }); return d($e,$e2,$o); });
t(function(){ $o=new AbC; return $o->f(5); });
t(function(){ $o=new CI; $o->fs=5; return d($o->fs); });
t(function(){ $o=new RP; return $o->wp(5); });
t(function(){ $o=new RD; $r=$o->wp(5); $o->fs=6; return d($r,$o->fs); });
t(function(){ $o=new RC; $e=fail(function() use($o){ $o->wp(5); }); $e2=fail(function() use($o){ $o->fs=5; }); $e3=fail(function() use($o){ $o->fs=[]; }); return d($e,$e2,$e3,$o); });
t(function(){ $o=new class extends A {}; $o->fs=5; $o->af=6; $p=new class extends A { public float|string $fs="z"; }; $e=fail(function() use($p){ $p->fs=5; }); $p->af=6; return d($o->fs,$o->af,$e,$p->fs,$p->af); });
t(function(){ $o=new AL; $o->fs=5; $o->af=$o; $o->o=new AL; $o->o->af=6; return d($o->fs,get_class($o->af),$o->o->af); });
t(function(){ $o=new PP(5,6); $r=$o->g(); return d($r,$o->w(7)); });
t(function(){ $o=new PC(5,6,7); $r=$o->g(); $e=fail(function() use($o){ $o->w(8); }); $e2=fail(function() use($o){ $o->fb=9; }); return d($r,$e,$e2,$o->g()); });
t(function(){ $o=new PD(5,6); $r=$o->g(); return d($r,$o->w(7)); });
t(function(){ return d((new LP)->sv(new LK,5),LP::ss(new LK,6),(new LP)->sv(new LP,7)); });
t(function(){ $o=new LK; $e=fail(function() use($o){ $o->w(5); }); return d($e,$o); });
t(function(){ $o=new LK2; $r=(new LP)->sv($o,5); $o->x=5; return d($r,$o); });
t(function(){ $o=new LK; $e=fail(function() use($o){ $o->x=5; }); return d($e,$o); });
t(function(){ $o=new SP; $o->ix=5; $e=fail(function(){ SP::$sx=5; }); return d($o->ix,$e,SP::$sx); });
t(function(){ $e=fail(function(){ eval('readonly class RR { function __construct(public float|string $a, public self|float|null $b=null){} } return 1;'); }); $o=new RR(5,6); $e2=fail(function() use($o){ $o->a=7; }); return d($e,$o,$e2); });
t(function(){ $o=new LK; $f=Closure::bind(function($o){ $o->x=5; return d($o); },null,LK::class); $e=fail(function() use($f,$o,&$r){ $r=$f($o); }); return d($e,$r,$o); });
