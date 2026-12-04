<?php

function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
class A{ public int $i=1; public float|string $fs="5"; public string $s="s"; public mixed $m=1; public int|float $if=1; public ?A $a=null; public A|float|null $af=null; public float|bool $fb=false; public $u=1;
 static float|string $sfs="5"; static string $ss="s"; static int $si=1; static A|float|null $saf=null; static mixed $sm=1; }
function fs(float|string $x){return $x;} function af(A|float|null $x){return $x;} function rfs(float|string &$x){} function fb(float|bool $x){return $x;}

require __DIR__.'/inc/strict_lib.inc';
t(function(){ return d(strict_fs(5)); });
t(function(){ return d(fs(5), fs("5"), af(5), af("5"), fb(5)); });
t(function(){ $o=new A; strict_write($o,5); return d($o->fs); });
t(function(){ $o=new A; $r=&$o->s; try{strict_write($o,5);}catch(\Throwable $e){return get_class($e)." ".d($o->fs);} return d($o->fs); });
t(function(){ $o=new A; $r=&$o->s; $o->fs=&$r; try{strict_write($o,5);}catch(\Throwable $e){return get_class($e)." ".d($o->s);} return d($o->s); });
t(function(){ $o=new A; return d(strict_ret($o),$o->i); });
t(function(){ $o=new A; try{strict_rfs($o);}catch(\Throwable $e){return get_class($e)." ".d($o->i);} return d($o->i); });
t(function(){ return d(strict_inner(5)); });
t(function(){ try{ return d(strict_inner("5")); }catch(\Throwable $e){ return get_class($e); } });
t(function(){ return d(strict_cb("fs",5)); });
t(function(){ return d(strict_cb(fn(float|string $x)=>$x,5)); });
t(function(){ return d((new StrictP(5))->p, (new StrictP("5"))->p); });
t(function(){ $p=new StrictP(1); return d($p->set(5), $p->p); });
t(function(){ $p=new StrictP(1); $p->p=5; return d($p->p); });
t(function(){ $p=new StrictP(1); $p->p="5"; $p->p++; return d($p->p); });
t(function(){ $p=new StrictP(1); return d($p->inc(), $p->p); });
t(function(){ $o=new A; $o->fs=5; $o->af=5; $o->fb=5; return d($o->fs,$o->af,$o->fb); });
