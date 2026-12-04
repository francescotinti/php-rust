<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class A{ public int $i=1; public int|float $if=1.5; public mixed $m=1.5; public float|string $fs="s"; public A|float|null $af=null; public string $s="s"; public ?float $nf=null; public float $f=1.5; public static float|string $sfs="s"; public static int $si=1; public array $arr=[1,2]; public float|bool $fb=false; public float|array $fa=[]; }
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
t(function(){ $o=new A; $o->fs="5"; $o->fs++; return d($o->fs); });
t(function(){ $o=new A; $o->fs="5"; ++$o->fs; return d($o->fs); });
t(function(){ $o=new A; $o->fs="5"; $o->fs--; return d($o->fs); });
t(function(){ $o=new A; $o->fs="5"; $x=$o->fs++; return d($x,$o->fs); });
t(function(){ $o=new A; $o->fs="5"; $o->fs+=1; return d($o->fs); });
t(function(){ $o=new A; $o->fs="5"; $o->fs*=2; return d($o->fs); });
t(function(){ $o=new A; $o->fs=2.0; $o->fs**=2; $o->fs%=3; return d($o->fs); });
t(function(){ $o=new A; $o->fs=2.0; $o->fs|=1; return d($o->fs); });
t(function(){ $o=new A; $o->fs=2.5; $o->fs=(int)$o->fs; return d($o->fs); });
t(function(){ $o=new A; $o->fs="5"; $r=&$o->fs; $r++; return d($o->fs); });
t(function(){ $o=new A; $o->fs="5"; $r=&$o->fs; $r+=1; return d($o->fs); });
t(function(){ $o=new A; $o->fs="5"; $r=&$o->fs; $o->fs++; return d($o->fs); });
t(function(){ $o=new A; $o->fs="5"; $r=&$o->fs; $o->fs+=1; return d($o->fs); });
t(function(){ A::$sfs="5"; A::$sfs++; return d(A::$sfs); });
t(function(){ A::$sfs="5"; A::$sfs+=1; return d(A::$sfs); });
t(function(){ $o=new A; $o->af=1.5; $o->af<<=1; return d($o->af); });
t(function(){ $o=new A; $o->fb=true; $o->fb+=1; return d($o->fb); });
t(function(){ $o=new A; $o->fb=false; $o->fb++; return d($o->fb); });
t(function(){ $o=new A; $o->fs="a"; $o->fs.=5; return d($o->fs); });
t(function(){ $o=new A; $o->fs="z"; $o->fs++; return d($o->fs); });
t(function(){ $o=new A; $n='fs'; $o->$n="5"; $o->$n++; $o->{$n}-=2; return d($o->fs); });
t(function(){ $o=new A; $o->fs="5"; $o->fs??=1; $o->fs=-$o->fs; return d($o->fs); });
t(function(){ $o=new A; $o->nf=null; $o->nf++; return d($o->nf); });
t(function(){ $o=new A; $o->af=null; $o->af++; return d($o->af); });
