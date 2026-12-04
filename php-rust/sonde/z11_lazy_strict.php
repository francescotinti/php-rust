<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}
class A{ public float|string $fs="5"; public string $s="s"; public int $i=1; public self|float|null $af=null; public ?float $nf=null; public int|float $if=1; public mixed $m=1; public float|bool $fb=false; public array $arr=[]; public static float|string $sfs="st"; }

function shared(){ return unserialize('O:1:"A":2:{s:2:"fs";s:1:"5";s:1:"s";R:2;}'); }
function rc(){ return new ReflectionClass(A::class); }
t(function(){ $g=rc()->newLazyGhost(function($o){ $o->fs="init"; }); $g->fs=5; return d($g); });
t(function(){ $g=rc()->newLazyGhost(function($o){ $o->fs="init"; }); $x=$g->s; $g->fs=5; return d($g->fs); });
t(function(){ $g=rc()->newLazyGhost(function($o){ $o->s=&$o->fs; }); $e=fail(function() use($g){ $g->fs=5; }); return d($e,$g->fs,$g->s); });
t(function(){ $g=rc()->newLazyGhost(function($o){ $o->fs=5; $o->af=6; }); return d($g->fs,$g->af); });
t(function(){ $g=rc()->newLazyGhost(function($o){ try{ $o->fs++; }catch(\TypeError $e){} }); $e=fail(function() use($g){ $g->s=[]; }); return d($e,$g->s,$g->fs); });
t(function(){ $p=rc()->newLazyProxy(function(){ return new A; }); $p->fs=5; return d($p->fs,$p->s); });
t(function(){ $real=shared(); $p=rc()->newLazyProxy(function() use($real){ return $real; }); $e=fail(function() use($p){ $p->fs=5; }); return d($e,$real->fs,$real->s); });
t(function(){ $real=shared(); $p=rc()->newLazyProxy(function() use($real){ return $real; }); $x=$p->i; $e=fail(function() use($p){ $p->fs=5; }); return d($e,$real->fs,$real->s); });
t(function(){ $real=new A; $real->s=&$real->fs; $p=rc()->newLazyProxy(function() use($real){ return $real; }); $e=fail(function() use($p){ $p->fs=5; }); return d($e,$real->fs,$real->s); });
t(function(){ $a=[new A]; $a[0]->s=&$a[0]->fs; $real=$a[0]; $p=rc()->newLazyProxy(function() use($real){ return $real; }); $e=fail(function() use($p){ $p->fs=5; }); return d($e,$real->fs,$real->s); });
t(function(){ $real=shared(); $p=rc()->newLazyProxy(function() use($real){ return $real; }); $e=fail(function() use($p){ $p->fs++; }); $e2=fail(function() use($p){ $p->fs+=1; }); return d($e,$e2,$real->fs,$real->s); });
t(function(){ $real=new A; $p=rc()->newLazyProxy(function() use($real){ return $real; }); $p->fs=5; $p->af=6; $p->nf=7; return d($real->fs,$real->af,$real->nf); });
t(function(){ $real=new A; $p=rc()->newLazyProxy(function() use($real){ return $real; }); $e=fail(function() use($p){ $p->s=5; }); $e2=fail(function() use($p){ $p->fs=[]; }); return d($e,$e2,$real->s,$real->fs); });
t(function(){ $g=rc()->newLazyGhost(function($o){ }); rc()->getProperty("fs")->skipLazyInitialization($g); $g->fs=5; return d($g->fs, rc()->isUninitializedLazyObject($g)); });
t(function(){ $g=rc()->newLazyGhost(function($o){ }); rc()->getProperty("fs")->setRawValueWithoutLazyInitialization($g,"raw"); $g->fs=5; return d($g->fs); });
t(function(){ $g=rc()->newLazyGhost(function($o){ $o->s=&$o->fs; }); rc()->initializeLazyObject($g); $c=clone $g; $e=fail(function() use($c){ $c->fs=5; }); return d($e,$c->fs,$c->s); });
t(function(){ $g=rc()->newLazyGhost(function($o){ throw new \RuntimeException("init-boom"); }); $e=fail(function() use($g){ $g->fs=5; }); $e2=fail(function() use($g){ $g->s=[]; }); return d($e,$e2); });
t(function(){ $real=shared(); $p=rc()->newLazyProxy(function() use($real){ return $real; }); $s=serialize($p); $u=unserialize($s); $e=fail(function() use($u){ $u->fs=5; }); return d($s,$e,$u->fs,$u->s); });
