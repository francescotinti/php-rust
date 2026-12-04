<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}
class A{ public float|string $fs="5"; public string $s="s"; public int $i=1; public self|float|null $af=null; public ?float $nf=null; public int|float $if=1; public mixed $m=1; public float|bool $fb=false; public array $arr=[]; public static float|string $sfs="st"; }

#[AllowDynamicProperties] class Dy { public float|string $fs="a"; }
class B extends A { public string $extra="e"; function setp($v){ $this->fs=$v; } }
class C extends A { public float|string $fs="c"; public float|string|null $s2=null; }
class P { private float|string $x="p"; function setP($v){ $this->x=$v; } function getP(){ return $this->x; } }
class K extends P { private string $x="k"; function setK($v){ $this->x=$v; } function getK(){ return $this->x; } }
class P2 { private string $x="p"; function setP($v){ $this->x=$v; } function getP(){ return $this->x; } }
class K2 extends P2 { private float|string $x="k"; function setK($v){ $this->x=$v; } function getK(){ return $this->x; } }
class P3 { protected float|string $x="p"; function setP($v){ $this->x=$v; } }
class K3 extends P3 { public float|string $x="k"; }
trait Tr { public float|string $tp="t"; function sett($v){ $this->tp=$v; } }
class UT { use Tr; }
abstract class Ab { public float|string $ab="a"; abstract function f(); }
t(function(){ $o=new Dy; $o->dyn=5; $o->fs=5; return d($o); });
t(function(){ $o=new Dy; $o->dyn=5; $r=&$o->dyn; $o->fs=5; $o->dyn=6; return d($o); });
t(function(){ $o=new stdClass; $o->fs=5; $o->{"0"}=5; return d($o); });
t(function(){ $o=new A; unset($o->fs); $o->fs=5; return d($o); });
t(function(){ $o=new A; unset($o->s,$o->fs,$o->i); $o->i=3; $o->fs=5; $e=fail(function() use($o){ $o->s=5; }); return d($e,$o); });
t(function(){ $o=new A; unset($o->fs); $e=fail(function() use($o){ $o->fs=[]; }); $e2=fail(function() use($o){ return $o->fs; }); return d($e,$e2); });
t(function(){ $o=new B; $o->fs=5; $o->setp(6); return d($o->fs); });
t(function(){ $o=new C; $o->fs=5; $o->s2=6; $o->af=7; return d($o); });
t(function(){ $o=new K; $o->setP(5); $e=fail(function() use($o){ $o->setK(5); }); return d($e,$o->getP(),$o->getK(),$o); });
t(function(){ $o=new K2; $o->setK(5); $e=fail(function() use($o){ $o->setP(5); }); return d($e,$o->getP(),$o->getK(),$o); });
t(function(){ $o=new K3; $o->setP(5); $o->x=6; return d($o); });
t(function(){ $o=new UT; $o->tp=5; $o->sett(6); return d($o); });
t(function(){ $o=new class extends Ab { function f(){ $this->ab=5; return $this->ab; } }; return d($o->f()); });
t(function(){ $o=new class { public float|string $a="x"; public self|float $b=1.5; function w(){ $this->a=5; $this->b=6; return $this; } }; return d($o->w()->a,$o->b); });
t(function(){ $a=[new A,new A]; $a[0]->fs=5; $a[1]->af=6; foreach($a as $x){ $x->fb=7; } return d($a[0]->fs,$a[1]->af,$a[0]->fb); });
t(function(){ $o=new A; $o->af=new A; $o->af->fs=5; $o->af->af=6; return d($o->af->fs,$o->af->af); });
t(function(){ $o=new A; $n="fs"; $e=fail(function() use($o,$n){ $o->$n=5; }); $o->fs=6; return d($e,$o->fs); });
t(function(){ $o=new A; $w=WeakReference::create($o); $w->get()->fs=5; return d($o->fs); });
t(function(){ $o=new A; $p=(array)$o; $p["fs"]=5; $o2=(object)$p; $j=json_encode($o); $v=var_export($o,true); return d($p["fs"],$o2->fs,$j,$v); });
t(function(){ $o=new A; $o->fs=5; $s=serialize($o); $u=unserialize($s); $u->fs=7; return d($s,$u->fs); });
