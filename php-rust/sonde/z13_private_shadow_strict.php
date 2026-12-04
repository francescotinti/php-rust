<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}

class P2 { private string $x="p"; public string $y="py"; function setP($v){ $this->x=$v; } function getP(){ return $this->x; } function incP(){ $this->x++; } }
class K2 extends P2 { private float|string $x="k"; function setK($v){ $this->x=$v; } function getK(){ return $this->x; } }
class P4 { private int $x=1; function setP($v){ $this->x=$v; } function getP(){ return $this->x; } }
class K4 extends P4 { private self|float|null $x=null; function getK(){ return $this->x; } }
class K5 extends P4 { public float|string $x="k"; }
class P6 { private float|string $x="p"; function setP($v){ $this->x=$v; } function getP(){ return $this->x; } }
class K6 extends P6 { private string $x="k"; function setK($v){ $this->x=$v; } function getK(){ return $this->x; } }
class K7 extends P2 { public $x="dyn"; }
class K8 extends P2 { private ?float $x=null; function getK(){ return $this->x; } }
class An { public self|float $b=1.5; function w($v){ $this->b=$v; return $this->b; } }
t(function(){ $o=new K2; $e=fail(function() use($o){ $o->setP(5); }); return d($e,$o->getP(),$o->getK()); });
t(function(){ $o=new K2; $o->setP(5); return d($o); });
t(function(){ $o=new K2; $o->setK(5); return d($o->getP(),$o->getK()); });
t(function(){ $o=new K2; $e=fail(function() use($o){ $o->setP(0); }); return d($e,$o); });
t(function(){ $o=new P2; $e=fail(function() use($o){ $o->setP(5); }); return d($e,$o->getP()); });
t(function(){ $o=new K4; $e=fail(function() use($o){ $o->setP("x"); }); $o->setP(5); return d($e,$o->getP(),$o->getK()); });
t(function(){ $o=new K4; $e=fail(function() use($o){ $o->setP(1.5); }); return d($e,$o->getP(),$o->getK()); });
t(function(){ $o=new K5; $o->setP(5); $o->x=6; return d($o->getP(),$o->x); });
t(function(){ $o=new K5; $e=fail(function() use($o){ $o->setP("s"); }); return d($e,$o->getP(),$o->x); });
t(function(){ $o=new K6; $e=fail(function() use($o){ $o->setP(5); }); $e2=fail(function() use($o){ $o->setK(5); }); return d($e,$e2,$o->getP(),$o->getK()); });
t(function(){ $o=new K7; $e=fail(function() use($o){ $o->setP(5); }); $o->x=5; return d($e,$o->getP(),$o->x); });
t(function(){ $o=new K8; $e=fail(function() use($o){ $o->setP(5); }); return d($e,$o->getP(),$o->getK()); });
t(function(){ $o=new K2; $f=Closure::bind(function($o){ $o->x=5; return $o->x; },null,P2::class); $e=fail(function() use($f,$o){ return $f($o); }); return d($e,$o->getP(),$o->getK()); });
t(function(){ $o=new An; return d($o->w(6),$o->b); });
t(function(){ $o=new class { public self|float $b=1.5; function w($v){ $this->b=$v; return $this->b; } }; return d($o->w(6)); });
t(function(){ $o=new class { public self|float $b=1.5; function w($v){ $this->b=$v; return $this->b; } }; $e=fail(function() use($o){ $o->w("x"); }); return d($e,$o->b); });
t(function(){ $o=new class { public float|string $a="x"; function w($v){ $this->a=$v; return $this->a; } }; return d($o->w(6)); });
t(function(){ $g=(new ReflectionClass(An::class))->newLazyGhost(function($o){ }); $g->b=5; return d($g); });
