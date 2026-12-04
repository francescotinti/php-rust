<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
class A{ public int $i=1; public float|string $fs="5"; public string $s="s"; public mixed $m=1; public int|float $if=1; public ?A $a=null; public A|float|null $af=null; public float|bool $fb=false; public $u=1;
 static float|string $sfs="5"; static string $ss="s"; static int $si=1; static A|float|null $saf=null; static mixed $sm=1; }
function fs(float|string $x){return $x;} function af(A|float|null $x){return $x;} function rfs(float|string &$x){} function fb(float|bool $x){return $x;}

t(function(){ $o=new A; $o->s=&$o->fs; $q=clone $o; unset($o); try{$q->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($q->s,$q->fs);} return d($q->s,$q->fs); });
t(function(){ $o=new A; $o->s=&$o->fs; $q=clone $o; $o=null; gc_collect_cycles(); try{$q->fs++;}catch(\Throwable $e){return get_class($e)." ".d($q->s,$q->fs);} return d($q->s,$q->fs); });
t(function(){ $o=new A; $o->s=&$o->fs; $q=clone $o; try{$q->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($q->s,$q->fs,$o->s);} return d($q->s,$q->fs,$o->s); });
t(function(){ $o=new A; $o->s=&$o->fs; $q=clone $o; unset($o); try{$q->fs+=1;}catch(\Throwable $e){return get_class($e)." ".d($q->s,$q->fs);} return d($q->s,$q->fs); });
t(function(){ $o=new A; $o->i=&$o->if; $q=clone $o; unset($o); try{$q->af=5;}catch(\Throwable $e){return get_class($e)." ".d($q->af);} return d($q->af,$q->i); });
t(function(){ $o=new A; $r=&$o->s; $q=clone $o; unset($o); unset($r); try{$q->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($q->s,$q->fs);} return d($q->s,$q->fs); });
t(function(){ $o=new A; $o->m=&$o->fs; $q=clone $o; unset($o); try{$q->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($q->m,$q->fs);} return d($q->m,$q->fs); });
t(function(){ $o=new A; $o->s=&$o->fs; $q=clone $o; unset($o); try{$q->fs=5.5;}catch(\Throwable $e){return get_class($e)." ".d($q->s,$q->fs);} return d($q->s,$q->fs); });
t(function(){ $o=new A; $o->s=&$o->fs; $q=clone $o; unset($o); try{rfs($q->fs);}catch(\Throwable $e){return get_class($e)." ".d($q->s,$q->fs);} return d($q->s,$q->fs); });
t(function(){ $o=new A; $o->s=&$o->fs; $q=clone $o; unset($o); $n="fs"; try{$q->$n=7;}catch(\Throwable $e){return get_class($e)." ".d($q->s,$q->fs);} return d($q->s,$q->fs); });
t(function(){ $f=function(){$o=new A; $o->s=&$o->fs; return clone $o;}; $q=$f(); try{$q->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($q->s,$q->fs);} return d($q->s,$q->fs); });
t(function(){ $f=function(){$o=new A; $o->s=&$o->fs; return clone $o;}; $q=$f(); try{$q->fs--;}catch(\Throwable $e){return get_class($e)." ".d($q->s,$q->fs);} return d($q->s,$q->fs); });
t(function(){ $f=function(){$o=new A; $o->s=&$o->fs; return clone $o;}; $q=$f(); try{$q->s="z"; $q->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($q->s,$q->fs);} return d($q->s,$q->fs); });
t(function(){ $f=function(){$o=new A; $o->i=&$o->if; return clone $o;}; $q=$f(); try{$q->if=2.5;}catch(\Throwable $e){return get_class($e)." ".d($q->i,$q->if);} return d($q->i,$q->if); });
t(function(){ $o=new A; $q=clone $o; $q->fs=5; return d($q->fs,$o->fs); });
t(function(){ $o=new A; $q=clone $o; $q->af=5; $o->fb=1; return d($q->af,$o->fb); });
