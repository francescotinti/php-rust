<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class A{ public int $i=1; public int|float $if=1.5; public mixed $m=1.5; public float|string $fs="s"; public A|float|null $af=null; public string $s="s"; public ?float $nf=null; public float $f=1.5; public static float|string $sfs="s"; public static int $si=1; public array $arr=[1,2]; public float|bool $fb=false; public float|array $fa=[]; }
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
t(function(){ $o=new A; $q=new A; $o->fs=1.5; $o->fs=&$q->m; $o->fs=5; return d($o->fs,$q->m); });
t(function(){ $o=new A; $q=new A; $o->fs=1.5; $o->fs=&$q->if; $o->fs=5; return d($o->fs,$q->if); });
t(function(){ $o=new A; $q=new A; $o->fs=1.5; $q->if=&$o->fs; $o->fs=5; return d($o->fs,$q->if); });
t(function(){ $o=new A; $q=new A; $o->fs=1.5; $q->m=&$o->fs; $o->fs=5; return d($o->fs,$q->m); });
t(function(){ $o=new A; $q=new A; $o->fs=1.5; $q->m=&$o->fs; $q->m=5; return d($o->fs,$q->m); });
t(function(){ $o=new A; $q=new A; $o->fs=1.5; $q->if=&$o->fs; $q->if=5; return d($o->fs,$q->if); });
t(function(){ $o=new A; $q=new A; $o->fs=&$q->s; $o->fs=5; return d($o->fs,$q->s); });
t(function(){ $o=new A; $q=new A; $o->fs=&$q->s; $q->s=5; return d($o->fs,$q->s); });
t(function(){ $o=new A; $q=new A; $o->fs=1.5; $o->fs=&$q->f; $o->fs=5; return d($o->fs,$q->f); });
t(function(){ $o=new A; $q=new A; $o->fs=1.5; $o->fs=&$q->f; $q->f=5; return d($o->fs,$q->f); });
t(function(){ $o=new A; $q=new A; $o->fs=1.5; $o->fs=&$q->nf; return d($o->fs,$q->nf); });
t(function(){ $o=new A; $q=new A; $o->fs=1.5; $q->af=1.5; $o->fs=&$q->af; $o->fs=5; return d($o->fs,$q->af); });
t(function(){ $o=new A; $q=new A; $o->fs=1.5; $q->fs=&$o->fs; $o->fs=5; return d($o->fs,$q->fs); });
t(function(){ $o=new A; $q=new A; $r=&$o->fs; $o->fs=5; return d($o->fs,$r); });
t(function(){ $o=new A; $q=new A; $r=&$o->fs; $r=5; return d($o->fs,$r); });
t(function(){ $o=new A; $q=new A; $o->fs=1.5; $q->m=&$o->fs; $r=&$q->m; $r=5; return d($o->fs,$q->m); });
t(function(){ $o=new A; $q=new A; $o->fs=1.5; $q->if=&$o->fs; $o->fs++; return d($o->fs,$q->if); });
t(function(){ $o=new A; $q=new A; $o->fs=1.5; $q->if=&$o->fs; $o->fs+=1; return d($o->fs,$q->if); });
t(function(){ $o=new A; $q=new A; $o->fs="5"; $q->m=&$o->fs; $o->fs++; return d($o->fs,$q->m); });
t(function(){ $o=new A; $q=new A; $o->fs="5"; $q->m=&$o->fs; $q->m++; return d($o->fs,$q->m); });
t(function(){ $o=new A; $q=new A; $o->fs=1.5; $q->m=&$o->fs; [$o->fs]=[5]; return d($o->fs,$q->m); });
t(function(){ $o=new A; $q=new A; $o->fs=1.5; $q->if=&$o->fs; foreach([5] as $o->fs){} return d($o->fs,$q->if); });
t(function(){ $o=new A; $q=new A; $o->fs=1.5; $q->if=&$o->fs; $n='fs'; $o->$n=5; return d($o->fs,$q->if); });
t(function(){ $o=new A; $q=new A; $o->fs=1.5; $q->if=&$o->fs; unset($q->if); $o->fs=5; return d($o->fs); });
t(function(){ $o=new A; $q=new A; $o->fs=1.5; $q->if=&$o->fs; unset($q); $o->fs=5; return d($o->fs); });
