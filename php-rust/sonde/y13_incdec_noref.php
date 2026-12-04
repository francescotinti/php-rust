<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
class A{ public int $i=1; public float|string $fs="5"; public string $s="s"; public mixed $m=1; public int|float $if=1; public ?A $a=null; public A|float|null $af=null; public float|bool $fb=false; public $u=1;
 static float|string $sfs="5"; static string $ss="s"; static int $si=1; static A|float|null $saf=null; static mixed $sm=1; }
function fs(float|string $x){return $x;} function af(A|float|null $x){return $x;} function rfs(float|string &$x){} function fb(float|bool $x){return $x;}

t(function(){ $o=new A; $o->fs=5; $o->fs++; return d($o->fs); });
t(function(){ $o=new A; $o->fs="5"; $o->fs++; return d($o->fs); });
t(function(){ $o=new A; $o->fs="5"; $o->fs+=1; return d($o->fs); });
t(function(){ $o=new A; $o->fs="5"; $o->fs*=2; return d($o->fs); });
t(function(){ $o=new A; $o->fs="5"; $o->fs--; return d($o->fs); });
t(function(){ $o=new A; $o->fs="a"; $o->fs++; return d($o->fs); });
t(function(){ $o=new A; $o->fs="5"; $x=$o->fs++; return d($x,$o->fs); });
t(function(){ $o=new A; $o->fs="5"; $x=++$o->fs; return d($x,$o->fs); });
t(function(){ $o=new A; $o->af=5; $o->af++; return d($o->af); });
t(function(){ $o=new A; $o->af=null; try{$o->af++;}catch(\Throwable $e){return get_class($e)." ".d($o->af);} return d($o->af); });
t(function(){ $o=new A; $o->fb=5; $o->fb+=1; return d($o->fb); });
t(function(){ $o=new A; $o->fs="5"; $o->fs<<=1; return d($o->fs); });
t(function(){ $o=new A; $o->fs="5"; $o->fs%=3; return d($o->fs); });
t(function(){ $o=new A; $o->fs="5"; $o->fs|=1; return d($o->fs); });
t(function(){ $o=new A; $o->fs="5"; $o->fs=$o->i; return d($o->fs,$o->i); });
t(function(){ $o=new A; $o->fs=$o->i+1; $o->af=$o->i; return d($o->fs,$o->af,$o->i); });
t(function(){ $o=new A; $o->fs=$o->af=5; return d($o->fs,$o->af); });
t(function(){ $o=new A; $x=($o->fs=5); return d($x,$o->fs); });
t(function(){ $o=new A; $o->fs=5; return d($o->fs===5.0, $o->fs==5, is_float($o->fs), $o); });
t(function(){ $o=new A; $o->a=new A; $o->a->fs=5; $o->a->a=new A; $o->a->a->af=7; return d($o->a->fs,$o->a->a->af); });
t(function(){ $o=new A; $o->fs=strlen("abc"); $o->af=count([1,2]); return d($o->fs,$o->af); });
t(function(){ $o=new A; $o->fb=false; try{$o->fb++;}catch(\Throwable $e){return get_class($e)." ".d($o->fb);} return d($o->fb); });
