<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}
class A{ public float|string $fs="5"; public string $s="s"; public int $i=1; public self|float|null $af=null; public ?float $nf=null; public int|float $if=1; public mixed $m=1; public float|bool $fb=false; public array $arr=[]; public static float|string $sfs="st"; }

class TS { function __toString(): string { return "ts"; } }
class TB { function __toString(): string { throw new \LogicException("tb"); } }
t(function(){ $o=new A; $o->fs=5; $o->af=6; $o->nf=7; $o->fb=8; $o->if=9; return d($o); });
t(function(){ $o=new A; $o->s=5; $o->i="7"; $o->fs=true; return d($o->s,$o->i,$o->fs); });
t(function(){ $o=new A; $e=fail(function() use($o){ $o->s=[]; }); $e2=fail(function() use($o){ $o->i="x"; }); $e3=fail(function() use($o){ $o->fs=null; }); return d($e,$e2,$e3,$o->s,$o->i,$o->fs); });
t(function(){ $o=new A; $o->s=new TS; $o->fs=new TS; return d($o->s,$o->fs); });
t(function(){ $o=new A; $e=fail(function() use($o){ $o->s=new TB; }); $e2=fail(function() use($o){ $o->fs=new TB; }); $e3=fail(function() use($o){ $o->i=new TB; }); return d($e,$e2,$e3,$o->s,$o->fs,$o->i); });
t(function(){ $o=new A; $o->s=&$o->fs; $o->fs=5; return d($o->s,$o->fs); });
t(function(){ $o=new A; $o->s=&$o->fs; $o->fs++; $o->fs+=1; return d($o->s,$o->fs); });
t(function(){ $o=new A; $o->fs++; $o->af++; $n="fs"; $o->$n=9; return d($o->fs,$o->af); });
t(function(){ $o=new A; $o->i=&$o->if; $e=fail(function() use($o){ $o->if=1.5; }); return d($e,$o->i,$o->if); });
t(function(){ $o=new A; $e=fail(function() use($o){ $o->fs=new stdClass; }); $e2=fail(function() use($o){ $o->af="x"; }); $e3=fail(function() use($o){ $o->nf="1.5x"; }); return d($e,$e2,$e3,$o->fs,$o->af,$o->nf); });
t(function(){ $o=new A; $o->nf="1.5"; $o->if="7"; $o->fb="x"; $o->fs=1.0; return d($o->nf,$o->if,$o->fb,$o->fs); });
t(function(){ $o=unserialize('O:1:"A":2:{s:2:"fs";s:1:"5";s:1:"s";R:2;}'); $o->fs=5; return d($o->fs,$o->s); });
t(function(){ $a=[new A]; $a[0]->s=&$a[0]->fs; $a[0]->fs=5; return d($a[0]->fs,$a[0]->s); });
t(function(){ $o=new A; $r=&$o->fs; unset($r); $o->fs=5; $o->i=5.0; return d($o->fs,$o->i); });
t(function(){ $o=new A; $e=fail(function() use($o){ $o->i=5.5; }); $e2=fail(function() use($o){ $o->arr="x"; }); return d($e,$e2,$o->i); });
