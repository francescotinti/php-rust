<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}

class RO { public function __construct(public readonly float|string $p = 1) {} function set($v){ $this->p=$v; } }
class RU { public readonly float|string $p; public readonly ?float $q; function init($v){ $this->p=$v; } function initq($v){ $this->q=$v; } function __clone(){ } }
class PV { private float|string $x="p"; protected float|string $y="q"; public float|string $u; public float|string|null $z=null; function get(){ return [$this->x,$this->y]; } function setx($v){ $this->x=$v; } }
class PK extends PV { function sety($v){ $this->y=$v; } }
class MG { public float|string $fs="5"; private float|string $hid="h"; public $log=[]; function __set($n,$v){ $this->log[]="set $n ".gettype($v); } function __get($n){ $this->log[]="get $n"; return 1; } function __isset($n){return true;} function __unset($n){ $this->log[]="unset $n"; } }
enum E: int { case One=1; const float|string FS = 5.0; }
interface I { const float|string K = 1.5; }
t(function(){ $o=new RO; return d($o->p); });
t(function(){ $o=new RO; $o->p=5; return d($o->p); });
t(function(){ $o=new RO; $e=fail(function() use($o){ $o->set(5); }); return d($e,$o->p); });
t(function(){ $o=new RO(7); $e=fail(function() use($o){ $o->set("x"); }); return d($e,$o->p); });
t(function(){ $o=new RO(7); $e=fail(function() use($o){ $o->set([]); }); return d($e,$o->p); });
t(function(){ $o=new RU; $o->init(5); $e=fail(function() use($o){ $o->init(6); }); return d($e,$o->p); });
t(function(){ $o=new RU; $e=fail(function() use($o){ $o->p=5; }); $o->init(8); return d($e,$o->p); });
t(function(){ $o=new RU; $o->initq(5); $e=fail(function() use($o){ $o->initq(6); }); return d($e,$o->q); });
t(function(){ $o=new RU; $e=fail(function() use($o){ $o->init([]); }); $e2=fail(function() use($o){ $o->init(3); }); return d($e,$e2,$o); });
t(function(){ $o=new RU; $o->init(5); $c=clone $o; $e=fail(function() use($c){ $c->init(9); }); return d($e,$c->p); });
t(function(){ $o=new PV; $e=fail(function() use($o){ $o->x=5; }); return d($e,$o->get()); });
t(function(){ $o=new PV; $e=fail(function() use($o){ $o->y=5; }); return d($e,$o->get()); });
t(function(){ $o=new PV; $o->setx(5); return d($o->get()); });
t(function(){ $o=new PK; $o->sety(5); $o->setx(6); return d($o->get()); });
t(function(){ $o=new PV; $o->u=5; $o->z=6; return d($o->u,$o->z); });
t(function(){ $o=new PV; $e=fail(function() use($o){ return $o->u; }); $o->u=PHP_INT_MAX; return d($e,$o->u); });
t(function(){ $o=new PV; unset($o->z); $o->z=5; unset($o->u); $o->u=6; return d($o); });
t(function(){ $o=new MG; $o->hid=5; $o->nope=5; $o->fs=5; return d($o->fs,$o->log); });
t(function(){ $o=new MG; unset($o->fs); $o->fs=5; $x=$o->fs; return d($x,$o->log); });
t(function(){ $o=new RO(2); $e=fail(function() use($o){ $c=clone($o,["p"=>5]); return d($c->p); }); return d($e,$o->p); });
t(function(){ return d(E::FS, I::K, E::One->value); });
t(function(){ $o=new RO(2); $e=fail(function(){ $x=E::One; $x->value=5; }); $e2=fail(function() use($o){ $o->p++; }); $e3=fail(function() use($o){ $o->p=[]; }); return d($e,$e2,$e3,$o->p); });
