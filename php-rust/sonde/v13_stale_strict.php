<?php
declare(strict_types=1);

function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function s(callable $f, callable $g){ try{$r=$f();$m='ok '.(is_object($r)?get_class($r):var_export($r,true));}catch(\Throwable $e){$m=get_class($e).': '.$e->getMessage();} try{$st=var_export($g(),true);}catch(\Throwable $e){$st='ST-'.get_class($e).$e->getMessage();} return str_replace(["\n","  "],'',$m.' | '.$st);}
class A{ public int $i=1; public ?int $ni=1; public int|string $is=1; public float $f=1.5; public float|string $fs="s"; public A|float|null $af=null; public int|float $if=1; public mixed $m=1; public $u=1; public string $s="5"; public bool $b=true; public array $arr=[1,2];
 public static int $si=1; public static float|string $sfs="s"; public static int|float $sif=1; public static $su=1; public static ?int $sni=1;
 public function mfs(float|string &$x){return $x;} public static function sfs(float|string &$x){return $x;} }
function fs(float|string &$x){return $x;}
function af(A|float|null &$x){return $x;}
function fl(float &$x){return $x;}
function fb(float|bool &$x){return $x;}
function nf(?float &$x){return $x;}

t(function(){ $o=new A; try{fs($o->i);}catch(TypeError $e){} $o->i++; return $o->i; });
t(function(){ $o=new A; $r=&$o->i; try{fs($r);}catch(TypeError $e){} $r=7; return [$r,$o->i]; });
t(function(){ $o=new A; $r=&$o->i; unset($r); return s(fn()=>fs($o->i), fn()=>$o->i); });
t(function(){ $x=1; $r=&$x; fs($r); return [$x,$r]; });
t(function(){ $o=new A; $x=1; $o->i=&$x; unset($o->i); return [fs($x),$x]; });
t(function(){ $o=new A; $q=new A; $x=1; $o->i=&$x; $o->i=&$q->i; return [fs($x),$x,$o->i]; });
t(function(){ $x=1; (function() use(&$x){ $o=new A; $o->i=&$x; })(); return [fs($x),$x]; });
t(function(){ $o=new A; $x=PHP_INT_MAX; $o->i=&$x; unset($o); return [fs($x),$x]; });
t(function(){ $o=new A; $x=1; $o->i=&$x; unset($o->i); return [fl($x),$x]; });
t(function(){ $o=new A; $q=new A; $x=1; $o->i=&$x; $o->i=&$q->i; return [fl($x),$x,$o->i]; });
t(function(){ $x=1; (function() use(&$x){ $o=new A; $o->i=&$x; })(); return [fl($x),$x]; });
t(function(){ $o=new A; $x=PHP_INT_MAX; $o->i=&$x; unset($o); return [fl($x),$x]; });
t(function(){ $o=new A; $x=1; $o->i=&$x; unset($o->i); return [af($x),$x]; });
t(function(){ $o=new A; $q=new A; $x=1; $o->i=&$x; $o->i=&$q->i; return [af($x),$x,$o->i]; });
t(function(){ $x=1; (function() use(&$x){ $o=new A; $o->i=&$x; })(); return [af($x),$x]; });
t(function(){ $o=new A; $x=PHP_INT_MAX; $o->i=&$x; unset($o); return [af($x),$x]; });
t(function(){ $o=new A; $x=1; $o->i=&$x; unset($o->i); return [nf($x),$x]; });
t(function(){ $o=new A; $q=new A; $x=1; $o->i=&$x; $o->i=&$q->i; return [nf($x),$x,$o->i]; });
t(function(){ $x=1; (function() use(&$x){ $o=new A; $o->i=&$x; })(); return [nf($x),$x]; });
t(function(){ $o=new A; $x=PHP_INT_MAX; $o->i=&$x; unset($o); return [nf($x),$x]; });
t(function(){ $o=new A; $x=1; $o->m=&$x; return [fs($x),$x,$o->m]; });
t(function(){ $o=new A; $x=1; $o->i=&$x; $c=clone $o; unset($o->i); unset($c); return [fl($x),$x]; });
t(function(){ $o=new A; $x=1; $o->i=&$x; $c=clone $o; unset($o); return s(function() use(&$x){ return fl($x); }, fn()=>$c->i); });
t(function(){ $o=new A; $x=1; $o->i=&$x; $a=(array)$o; unset($o); return [fl($a['i']),$x]; });
t(function(){ $o=new A; $x=1; $o->i=&$x; $o->i=&$o->ni; return [fl($x),$x]; });
t(function(){ $x=1; $f=function() use(&$x){ $o=new A; $o->i=&$x; return 1; }; $f(); gc_collect_cycles(); return [fs($x),$x]; });
t(function(){ $o=new A; $x=1; $o->if=&$x; $o->i=&$x; unset($o->i); return [fs($x),$x,$o->if]; });
t(function(){ $o=new A; $x=1; $o->i=&$x; $o=new A; return [fl($x),$x]; });
t(function(){ $o=new A; $x=1; $r=5; $o->i=&$x; unset($o->i); return s(function() use($o,&$x){ $o->f=&$x; return $x; }, fn()=>$o->f); });
t(function(){ $x=1; (function() use(&$x){ $o=new A; $o->i=&$x; })(); $p=new A; return s(function() use($p,&$x){ $p->fs=&$x; return $x; }, fn()=>$p->fs); });
