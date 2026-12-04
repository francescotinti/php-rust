<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class A{ public int $i=1; public int|float $if=1.5; public mixed $m=1.5; public float|string $fs="s"; public A|float|null $af=null; public string $s="s"; public ?float $nf=null; public float $f=1.5; public static float|string $sfs="s"; public static int $si=1; public array $arr=[1,2]; public float|bool $fb=false; public float|array $fa=[]; }
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
require __DIR__.'/w16_lib_weak.inc';
t(function(){ return wk_fs(5); });
t(function(){ $v=5; wk_ref($v); return d($v); });
t(function(){ $o=new A; wk_ref($o->i); return d($o->i); });
t(function(){ return d(wk_ret()); });
t(function(){ return wk_set(new A,5); });
t(function(){ return wk_set(new A,"5"); });
t(function(){ return wk_call(function(float|string $x){ return d($x); },5); });
t(function(){ return wk_call(function(float|string $x){ return d($x); },true); });
t(function(){ $o=new A;$q=new A; wk_bind($o,$q); return d($o->fs,$q->if); });
t(function(){ $o=new A;$q=new A; wk_bind($o,$q); $o->fs=5; return d($o->fs,$q->if); });
t(function(){ $o=new A;$q=new A; wk_bind($o,$q); $q->if=5; return d($o->fs,$q->if); });
t(function(){ $w=new WK; $w->p=5; return d($w->p).$w->set(6); });
t(function(){ $w=new WK; return wk_call([$w,'set'],5); });
t(function(){ return wk_call('wk_fs',5); });
t(function(){ $o=new A; $o->if=1; wk_ref($o->if); return d($o->if); });
