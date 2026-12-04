<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
class A{ public int $i=1; public float|string $fs="5"; public string $s="s"; public mixed $m=1; public int|float $if=1; public ?A $a=null; public A|float|null $af=null; public float|bool $fb=false; public $u=1;
 static float|string $sfs="5"; static string $ss="s"; static int $si=1; static A|float|null $saf=null; static mixed $sm=1; }
function fs(float|string $x){return $x;} function af(A|float|null $x){return $x;} function rfs(float|string &$x){} function fb(float|bool $x){return $x;}

require __DIR__.'/inc/weak_lib.inc';
t(function(){ return d(weak_fs(5)); });
t(function(){ return d(weak_call_strict_cb("fs",5)); });
t(function(){ $o=new A; weak_write($o,5); return d($o->fs); });
t(function(){ $o=new A; weak_write($o,"7"); return d($o->fs); });
t(function(){ $o=new A; return d(weak_ret($o),$o->i); });
t(function(){ $o=new A; $r=&$o->s; weak_write($o,5); return d($o->fs); });
t(function(){ $o=new A; $r=&$o->s; $o->fs=&$r; try{weak_write($o,5);}catch(\Throwable $e){return get_class($e)." ".d($o->s);} return d($o->s); });
t(function(){ $o=new A; try{weak_rfs($o);}catch(\Throwable $e){return get_class($e)." ".d($o->i);} return d($o->i); });
t(function(){ return d(eval("return fs(5);")); });
t(function(){ return d(eval("declare(strict_types=0); return fs(\"5\");")); });
t(function(){ $o=new A; eval('$o->fs=5;'); return d($o->fs); });
t(function(){ $o=new A; $r=&$o->s; try{eval('$o->fs=5;');}catch(\Throwable $e){return get_class($e)." ".d($o->fs);} return d($o->fs); });
t(function(){ return d(weak_cls_new(5)->p); });
t(function(){ return d((new WeakP(5))->p, (new WeakP(5))->m(5)); });
t(function(){ try{ return d((new WeakP("5"))->p); }catch(\Throwable $e){ return get_class($e); } });
t(function(){ return d(array_map("weak_fs",[5,"6"])); });
