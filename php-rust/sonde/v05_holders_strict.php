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

t(function(){ $o=new A; $q=new A;$o->if=&$q->if; return s(fn()=>fs($o->if), fn()=>[$o->if,$q->if]); });
t(function(){ $o=new A; $q=new A; return s(fn()=>[$o->if=&$q->i, fs($o->if)], fn()=>[$o->if,$q->i]); });
t(function(){ $o=new A; $q=new A;$o->m=&$q->i; return s(fn()=>fs($o->m), fn()=>[$o->m,$q->i]); });
t(function(){ $o=new A; $q=new A;$o->m=&$q->if; return s(fn()=>fs($o->m), fn()=>[$o->m,$q->if]); });
t(function(){ $o=new A; $q=new A;$p=new A; $o->u=&$q->if; $p->m=&$o->u; return s(fn()=>fs($p->m), fn()=>[$p->m,$o->u,$q->if]); });
t(function(){ $o=new A; $q=new A;$p=new A; $o->u=&$q->if; $p->i=&$o->u; return s(fn()=>fs($o->u), fn()=>[$p->i,$o->u,$q->if]); });
t(function(){ $o=new A; $q=new A; return s(fn()=>[$o->if=&$q->is, fs($o->if)], fn()=>[$o->if,$q->is]); });
t(function(){ $o=new A; $q=new A;$o->m=&$q->i; unset($q->i); return s(fn()=>fs($o->m), fn()=>$o->m); });
t(function(){ $o=new A; $q=new A;$o->m=&$q->i; $q=null; return s(fn()=>fs($o->m), fn()=>$o->m); });
t(function(){ $o=new A; $q=new A;$o->m=&$q->i; $o->m=&$q->if; return s(fn()=>fs($o->m), fn()=>[$o->m,$q->i,$q->if]); });
t(function(){ $o=new A; $q=new A;$o->m=&$q->i; $o->u=&$o->m; $o->m=&$q->if; return s(fn()=>fs($o->u), fn()=>[$o->u,$o->m,$q->i,$q->if]); });
t(function(){ $o=new A; $r=5; return s(function() use($o,&$r){ $o->f=&$r; return $r; }, fn()=>$o->f); });
t(function(){ $o=new A; $r=5; return s(function() use($o,&$r){ $o->fs=&$r; return $r; }, fn()=>$o->fs); });
t(function(){ $o=new A; $r=5; return s(function() use($o,&$r){ $o->af=&$r; return $r; }, fn()=>$o->af); });
t(function(){ $o=new A; $r=PHP_INT_MAX; return s(function() use($o,&$r){ $o->fs=&$r; return $r; }, fn()=>$o->fs); });
t(function(){ $o=new A; $q=new A; return s(fn()=>$o->f=&$q->i, fn()=>[$o->f,$q->i]); });
t(function(){ $o=new A; $q=new A; return s(fn()=>$o->fs=&$q->i, fn()=>[$o->fs,$q->i]); });
t(function(){ $o=new A; $q=new A; return s(fn()=>$o->af=&$q->if, fn()=>[$o->af,$q->if]); });
t(function(){ $o=new A; $q=new A; return s(fn()=>$o->fs=&$q->if, fn()=>[$o->fs,$q->if]); });
t(function(){ $o=new A; $q=new A; return s(fn()=>$o->f=&$q->m, fn()=>[$o->f,$q->m]); });
t(function(){ $o=new A; $q=new A; return s(fn()=>$o->f=&$q->u, fn()=>[$o->f,$q->u]); });
t(function(){ $o=new A; $q=new A; return s(fn()=>$o->fs=&$q->is, fn()=>[$o->fs,$q->is]); });
t(function(){ $o=new A; $q=new A; return s(fn()=>$o->af=&$q->ni, fn()=>[$o->af,$q->ni]); });
t(function(){ $o=new A; $q=new A; return s(fn()=>$o->f=&$q->ni, fn()=>[$o->f,$q->ni]); });
t(function(){ $o=new A; $q=new A; return s(fn()=>$o->fs=&$q->s, fn()=>[$o->fs,$q->s]); });
t(function(){ $o=new A; $q=new A; return s(fn()=>$o->f=&$q->if, fn()=>[$o->f,$q->if]); });
t(function(){ $o=new A; $q=new A; return s(fn()=>$o->f=&A::$si, fn()=>[$o->f,A::$si]); });
t(function(){ $o=new A; $q=new A; return s(fn()=>$o->fs=&A::$sif, fn()=>[$o->fs,A::$sif]); });
t(function(){ $o=new A; $q=new A;$a=[7]; return s(fn()=>$o->f=&$q->arr[0], fn()=>[$o->f,$q->arr]); });
t(function(){ $o=new A; $q=new A;$p=new A; $p->if=&$q->if; return s(fn()=>$o->fs=&$q->if, fn()=>[$o->fs,$q->if,$p->if]); });
t(function(){ $o=new A; $q=new A;$p=new A; $p->i=&$q->m; return s(fn()=>$o->fs=&$q->m, fn()=>[$o->fs,$q->m,$p->i]); });
