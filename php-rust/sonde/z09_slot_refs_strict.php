<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}
class A{ public float|string $fs="5"; public string $s="s"; public int $i=1; public self|float|null $af=null; public ?float $nf=null; public int|float $if=1; public mixed $m=1; public float|bool $fb=false; public array $arr=[]; public static float|string $sfs="st"; }

function keep(){ static $k=[]; return $k; }
t(function(){ $o=new A; $r=&$o->fs; unset($r); $o->fs=5; return d($o->fs); });
t(function(){ $o=new A; $r=&$o->fs; unset($r); $e=fail(function() use($o){ $o->fs=[]; }); return d($e,$o->fs); });
t(function(){ $o=new A; $r=&$o->fs; $e=fail(function() use($o){ $o->fs=5; }); return d($e,$o->fs,$r); });
t(function(){ $o=new A; $a=[&$o->fs]; $e=fail(function() use($o){ $o->fs=5; }); return d($e,$o->fs,$a); });
t(function(){ $o=new A; $a=[&$o->fs]; unset($a); $e=fail(function() use($o){ $o->fs=5; }); return d($e,$o->fs); });
t(function(){ $o=new A; $x="a"; $o->fs=&$x; $c=function() use(&$x){ return $x; }; $e=fail(function() use($o){ $o->fs=5; }); return d($e,$o->fs,$c()); });
t(function(){ $o=new A; (function() use($o){ static $sv; $sv=&$o->fs; })(); $e=fail(function() use($o){ $o->fs=5; }); return d($e,$o->fs); });
t(function(){ $o=new A; $GLOBALS["gg"]=1; (function() use($o){ global $gg; $o->fs=&$gg; })(); $e=fail(function() use($o){ $o->fs=5; }); return d($e,$o->fs,$GLOBALS["gg"]); });
t(function(){ $o=new A; $q=new A; $q->fs=&$o->fs; $e=fail(function() use($o){ $o->fs=5; }); return d($e,$o->fs,$q->fs); });
t(function(){ $o=new A; $q=new A; $q->fs=&$o->fs; unset($q); $e=fail(function() use($o){ $o->fs=5; }); return d($e,$o->fs); });
t(function(){ $o=new A; $q=new A; $q->s=&$o->fs; unset($q->s); $e=fail(function() use($o){ $o->fs=5; }); return d($e,$o->fs); });
t(function(){ $o=new A; $q=new A; $q->s=&$o->fs; $q=null; $e=fail(function() use($o){ $o->fs=5; }); return d($e,$o->fs); });
t(function(){ $o=new A; $o->s=&$o->fs; $x="n"; $o->s=&$x; unset($x); $e=fail(function() use($o){ $o->fs=5; }); return d($e,$o->fs,$o->s); });
t(function(){ $o=new A; $o->m=&$o->fs; $e=fail(function() use($o){ $o->fs=5; }); return d($e,$o->fs,$o->m); });
t(function(){ $o=new A; $o->if=&$o->i; $e=fail(function() use($o){ $o->if=5; $o->i=6; }); $e2=fail(function() use($o){ $o->if=1.5; }); return d($e,$e2,$o->if,$o->i); });
t(function(){ $o=new A; $o->nf=&$o->fs; $e=fail(function() use($o){ $o->nf=5; }); $e2=fail(function() use($o){ $o->fs=6; }); return d($e,$e2,$o->fs,$o->nf); });
t(function(){ $o=new A; foreach([1] as $_){ $r=&$o->fs; } unset($r); $o->fs=5; $o->af=6; return d($o->fs,$o->af); });
t(function(){ $o=new A; $f=function(&$z){ $z="zz"; }; $f($o->fs); $e=fail(function() use($o){ $o->fs=5; }); return d($e,$o->fs); });
t(function(){ $o=new A; $a=["k"=>&$o->fs]; $b=$a; unset($a); $e=fail(function() use($o){ $o->fs=5; }); return d($e,$o->fs,$b); });
t(function(){ $o=new A; preg_match("/a/","a",$o->arr); sort($o->arr); $e=fail(function() use($o){ $o->fs=5; $o->arr=[1]; }); return d($e,$o->fs,$o->arr); });
t(function(){ $o=new A; $r=&$o->fs; $c=clone $o; unset($r); $e=fail(function() use($c){ $c->fs=5; }); $e2=fail(function() use($o){ $o->fs=7; }); return d($e,$e2,$o->fs,$c->fs); });
t(function(){ $o=new A; $o->s=&$o->fs; $c=clone $o; $e=fail(function() use($c){ $c->fs=5; }); return d($e,$o->fs,$o->s,$c->fs,$c->s); });
