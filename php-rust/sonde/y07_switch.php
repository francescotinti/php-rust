<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
class A{ public int $i=1; public float|string $fs="5"; public string $s="s"; public mixed $m=1; public int|float $if=1; public ?A $a=null; public A|float|null $af=null; public float|bool $fb=false; public $u=1;
 static float|string $sfs="5"; static string $ss="s"; static int $si=1; static A|float|null $saf=null; static mixed $sm=1; }
function fs(float|string $x){return $x;} function af(A|float|null $x){return $x;} function rfs(float|string &$x){} function fb(float|bool $x){return $x;}
class P2{ function __construct(public float|string $p){} } class H{ public $o; }
t(function(){ $o=new A; $p=new A; $r=&$p->i; $o->fs=5; return d($o->fs); });
t(function(){ $o=new A; $p=new A; $r=&$p->i; unset($r); $o->fs=5; return d($o->fs); });
t(function(){ $o=new A; $p=new A; $r=&$p->i; unset($p); $o->fs=5; return d($o->fs); });
t(function(){ $o=new A; $p=new A; $r=&$p->i; unset($p,$r); $o->fs=5; return d($o->fs); });
t(function(){ $o=new A; (function(){ $p=new A; $r=&$p->i; })(); $o->fs=5; return d($o->fs); });
t(function(){ $o=new A; $p=new A; $p->a=$p; $r=&$p->i; unset($r,$p); gc_collect_cycles(); $o->fs=5; return d($o->fs); });
t(function(){ $o=new A; $p=new A; $p->a=$p; $r=&$p->i; unset($r,$p); $o->fs=5; return d($o->fs); });
t(function(){ $o=new A; $o->fs=5; $r=&$o->i; $o->af=6; unset($r); $o->fb=7; return d($o->fs,$o->af,$o->fb); });
t(function(){ $o=new A; $r=&$o->fs; unset($r); $o->fs=5; return d($o->fs); });
t(function(){ $o=new A; $r=&$o->fs; $r="x"; unset($r); $o->fs++; return d($o->fs); });
t(function(){ $o=new A; $p=new A; $r=&$p->i; $o->fs=5.0; $o->fs="a"; $o->if=5; $o->m=5; $o->u=5; return d($o->fs,$o->if,$o->m,$o->u); });
t(function(){ $o=new A; $p=new A; $r=&$p->i; return d(fs(5), af(5), fb(5)); });
t(function(){ $o=new A; $p=new A; $r=&$p->i; $f=function():float|string{return 5;}; return d($f()); });
t(function(){ $o=new A; $p=new A; $r=&$p->i; $q=new P2(5); return d($q->p); });
t(function(){ $o=new A; $p=new A; $r=&$p->u; $o->fs=5; return d($o->fs); });
t(function(){ $o=new A; $x=1; $r=&$x; $o->fs=5; return d($o->fs); });
t(function(){ $o=new A; $p=new A; $w=WeakReference::create($p); $r=&$p->i; unset($p); $o->fs=5; return d($o->fs, $w->get()===null); });
t(function(){ $o=new A; $arr=[new A]; $r=&$arr[0]->i; $o->fs=5; return d($o->fs); });
t(function(){ $o=new A; $arr=[new A]; $r=&$arr[0]->s; $arr[0]->fs=&$r; try{$arr[0]->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($arr[0]->s);} return d($arr[0]->s); });
t(function(){ $h=new H; $h->o=new A; $r=&$h->o->s; $h->o->fs=&$r; unset($r); try{$h->o->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($h->o->s);} return d($h->o->s); });
t(function(){ $o=new A; for($k=0;$k<3;$k++){ $p=new A; $r=&$p->i; unset($r); unset($p); } $o->fs=5; $o->fs++; return d($o->fs); });
t(function(){ $o=new A; $o->fs=5; return d($o->fs); });
