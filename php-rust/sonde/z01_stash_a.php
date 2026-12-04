<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}
class A{ public float|string $fs="5"; public string $s="s"; public int $i=1; public self|float|null $af=null; public ?float $nf=null; public int|float $if=1; public mixed $m=1; public float|bool $fb=false; public array $arr=[]; public static float|string $sfs="st"; }
t(function(){ $o=new A;$q=new A; $e1=fail(function() use($o,$q){ $o->fs++; }); $e2=fail(function() use($o,$q){ $o->s=[]; }); return d($e1,$e2,$o,$q,A::$sfs); });
t(function(){ $o=new A;$q=new A; try{ $o->fs++; }catch(\TypeError $e){} $o->s=[]; return d($o,$q); });
t(function(){ $o=new A;$q=new A; $e1=fail(function() use($o,$q){ $o->fs+=1; }); $e2=fail(function() use($o,$q){ $o->i="x"; }); return d($e1,$e2,$o,$q,A::$sfs); });
t(function(){ $o=new A;$q=new A; try{ $o->fs+=1; }catch(\TypeError $e){} $o->i="x"; return d($o,$q); });
t(function(){ $o=new A;$q=new A; $e1=fail(function() use($o,$q){ $n="fs";$o->{$n}=5; }); $e2=fail(function() use($o,$q){ $o->fs=new stdClass; }); return d($e1,$e2,$o,$q,A::$sfs); });
t(function(){ $o=new A;$q=new A; try{ $n="fs";$o->{$n}=5; }catch(\TypeError $e){} $o->fs=new stdClass; return d($o,$q); });
t(function(){ $o=new A;$q=new A; $e1=fail(function() use($o,$q){ $o->s=&$o->fs;$o->fs++; }); $e2=fail(function() use($o,$q){ $o->i=null; }); return d($e1,$e2,$o,$q,A::$sfs); });
t(function(){ $o=new A;$q=new A; try{ $o->s=&$o->fs;$o->fs++; }catch(\TypeError $e){} $o->i=null; return d($o,$q); });
t(function(){ $o=new A;$q=new A; $e1=fail(function() use($o,$q){ $o->af++; }); $e2=fail(function() use($o,$q){ $o->fs=null; }); return d($e1,$e2,$o,$q,A::$sfs); });
t(function(){ $o=new A;$q=new A; try{ $o->af++; }catch(\TypeError $e){} $o->fs=null; return d($o,$q); });
t(function(){ $o=new A;$q=new A; $e1=fail(function() use($o,$q){ (new ReflectionProperty(A::class,"fs"))->setValue($o,5); }); $e2=fail(function() use($o,$q){ $o->s=5; }); return d($e1,$e2,$o,$q,A::$sfs); });
t(function(){ $o=new A;$q=new A; try{ (new ReflectionProperty(A::class,"fs"))->setValue($o,5); }catch(\TypeError $e){} $o->s=5; return d($o,$q); });
t(function(){ $o=new A;$q=new A; $e1=fail(function() use($o,$q){ A::$sfs=5; }); $e2=fail(function() use($o,$q){ $o->i=1.5; }); return d($e1,$e2,$o,$q,A::$sfs); });
t(function(){ $o=new A;$q=new A; try{ A::$sfs=5; }catch(\TypeError $e){} $o->i=1.5; return d($o,$q); });
t(function(){ $o=new A;$q=new A; $e1=fail(function() use($o,$q){ [$o->fs]=[5]; }); $e2=fail(function() use($o,$q){ $o->arr=5; }); return d($e1,$e2,$o,$q,A::$sfs); });
t(function(){ $o=new A;$q=new A; try{ [$o->fs]=[5]; }catch(\TypeError $e){} $o->arr=5; return d($o,$q); });
t(function(){ $o=new A;$q=new A; $e1=fail(function() use($o,$q){ foreach([5] as $o->fs){} }); $e2=fail(function() use($o,$q){ $q->s=5; }); return d($e1,$e2,$o,$q,A::$sfs); });
t(function(){ $o=new A;$q=new A; try{ foreach([5] as $o->fs){} }catch(\TypeError $e){} $q->s=5; return d($o,$q); });
