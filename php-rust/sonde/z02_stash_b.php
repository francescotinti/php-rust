<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}
class A{ public float|string $fs="5"; public string $s="s"; public int $i=1; public self|float|null $af=null; public ?float $nf=null; public int|float $if=1; public mixed $m=1; public float|bool $fb=false; public array $arr=[]; public static float|string $sfs="st"; }
t(function(){ $o=new A;$q=new A; $e1=fail(function() use($o,$q){ $o->fs--; }); $e2=fail(function() use($o,$q){ $o->fb="x"; }); return d($e1,$e2,$o,$q,A::$sfs); });
t(function(){ $o=new A;$q=new A; try{ $o->fs--; }catch(\TypeError $e){} $o->fb="x"; return d($o,$q); });
t(function(){ $o=new A;$q=new A; $e1=fail(function() use($o,$q){ $o->fs*=2; }); $e2=fail(function() use($o,$q){ $q->fs=[]; }); return d($e1,$e2,$o,$q,A::$sfs); });
t(function(){ $o=new A;$q=new A; try{ $o->fs*=2; }catch(\TypeError $e){} $q->fs=[]; return d($o,$q); });
t(function(){ $o=new A;$q=new A; $e1=fail(function() use($o,$q){ $o->af??=5; }); $e2=fail(function() use($o,$q){ $o->nf="1"; }); return d($e1,$e2,$o,$q,A::$sfs); });
t(function(){ $o=new A;$q=new A; try{ $o->af??=5; }catch(\TypeError $e){} $o->nf="1"; return d($o,$q); });
t(function(){ $o=new A;$q=new A; $e1=fail(function() use($o,$q){ ["a"=>$o->fs]=["a"=>5]; }); $e2=fail(function() use($o,$q){ $o->s=[]; }); return d($e1,$e2,$o,$q,A::$sfs); });
t(function(){ $o=new A;$q=new A; try{ ["a"=>$o->fs]=["a"=>5]; }catch(\TypeError $e){} $o->s=[]; return d($o,$q); });
t(function(){ $o=new A;$q=new A; $e1=fail(function() use($o,$q){ $x=5;$o->fs=&$x; }); $e2=fail(function() use($o,$q){ $o->i="x"; }); return d($e1,$e2,$o,$q,A::$sfs); });
t(function(){ $o=new A;$q=new A; try{ $x=5;$o->fs=&$x; }catch(\TypeError $e){} $o->i="x"; return d($o,$q); });
t(function(){ $o=new A;$q=new A; $e1=fail(function() use($o,$q){ $o->m=&$o->fs;$o->fs+=2; }); $e2=fail(function() use($o,$q){ $o->fs=new stdClass; }); return d($e1,$e2,$o,$q,A::$sfs); });
t(function(){ $o=new A;$q=new A; try{ $o->m=&$o->fs;$o->fs+=2; }catch(\TypeError $e){} $o->fs=new stdClass; return d($o,$q); });
t(function(){ $o=new A;$q=new A; $e1=fail(function() use($o,$q){ $r=&$o->fs;$r=5; }); $e2=fail(function() use($o,$q){ $o->i=null; }); return d($e1,$e2,$o,$q,A::$sfs); });
t(function(){ $o=new A;$q=new A; try{ $r=&$o->fs;$r=5; }catch(\TypeError $e){} $o->i=null; return d($o,$q); });
t(function(){ $o=new A;$q=new A; $e1=fail(function() use($o,$q){ $f=function(float|string &$z){};$f($o->i); }); $e2=fail(function() use($o,$q){ $o->fs=null; }); return d($e1,$e2,$o,$q,A::$sfs); });
t(function(){ $o=new A;$q=new A; try{ $f=function(float|string &$z){};$f($o->i); }catch(\TypeError $e){} $o->fs=null; return d($o,$q); });
t(function(){ $o=new A;$q=new A; $e1=fail(function() use($o,$q){ $o->s=&$o->fs;$n="fs";$o->$n=7; }); $e2=fail(function() use($o,$q){ $o->s=5; }); return d($e1,$e2,$o,$q,A::$sfs); });
t(function(){ $o=new A;$q=new A; try{ $o->s=&$o->fs;$n="fs";$o->$n=7; }catch(\TypeError $e){} $o->s=5; return d($o,$q); });
