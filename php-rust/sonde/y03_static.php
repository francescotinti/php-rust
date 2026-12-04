<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
class A{ public int $i=1; public float|string $fs="5"; public string $s="s"; public mixed $m=1; public int|float $if=1; public ?A $a=null; public A|float|null $af=null; public float|bool $fb=false; public $u=1;
 static float|string $sfs="5"; static string $ss="s"; static int $si=1; static A|float|null $saf=null; static mixed $sm=1; }
function fs(float|string $x){return $x;} function af(A|float|null $x){return $x;} function rfs(float|string &$x){} function fb(float|bool $x){return $x;}
class S2{ static float|string $v="5"; static function bump(){ static::$v=5; return ++self::$v; } static function setv($x){ self::$v=$x; return static::$v; } }
t(function(){ A::$sfs=5; return d(A::$sfs); });
t(function(){ A::$sfs="5"; A::$sfs++; return d(A::$sfs); });
t(function(){ A::$saf=5; return d(A::$saf); });
t(function(){ A::$sfs="5"; A::$sfs+=1; return d(A::$sfs); });
t(function(){ A::$sfs="5"; $o=new A; $o->s=&A::$sfs; try{A::$sfs=5;}catch(\Throwable $e){return get_class($e)." ".d($o->s,A::$sfs);} return d($o->s,A::$sfs); });
t(function(){ A::$sfs="5"; $o=new A; $r=&A::$sfs; $o->s=&$r; unset($r); try{A::$sfs++;}catch(\Throwable $e){return get_class($e)." ".d($o->s,A::$sfs);} return d($o->s,A::$sfs); });
t(function(){ A::$ss="s"; $o=new A; $o->fs=&A::$ss; try{$o->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($o->fs,A::$ss);} return d($o->fs,A::$ss); });
t(function(){ A::$ss="s"; $o=new A; $o->fs=&A::$ss; try{$o->fs++;}catch(\Throwable $e){return get_class($e)." ".d($o->fs,A::$ss);} return d($o->fs,A::$ss); });
t(function(){ A::$ss="s"; $o=new A; $r=&A::$ss; $o->fs=&$r; unset($r); try{$o->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($o->fs,A::$ss);} return d($o->fs,A::$ss); });
t(function(){ A::$ss="s"; $f=function(){ $o=new A; $r=&A::$ss; $o->fs=&$r; return $o; }; $o=$f(); try{$o->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($o->fs,A::$ss);} return d($o->fs,A::$ss); });
t(function(){ A::$sfs="5"; $r=&A::$sfs; try{$r=5;}catch(\Throwable $e){return get_class($e)." ".d(A::$sfs);} return d(A::$sfs); });
t(function(){ A::$sfs="5"; try{rfs(A::$sfs);}catch(\Throwable $e){return get_class($e)." ".d(A::$sfs);} return d(A::$sfs); });
t(function(){ A::$si=1; $r=&A::$si; return d(fs($r), A::$si); });
t(function(){ A::$si=1; return d(fs(A::$si), A::$si); });
t(function(){ A::$sfs="5"; $o=new A; $o->fs=5; return d($o->fs,A::$sfs); });
t(function(){ A::$sfs="5"; $r=&A::$ss; $o=new A; try{$o->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($o->fs);} return d($o->fs); });
t(function(){ A::$sfs="5"; A::$ss="s"; return eval("A::\$ss=&A::\$sfs; try{A::\$sfs=5;}catch(\\Throwable \$e){return get_class(\$e).\" \".d(A::\$ss,A::\$sfs);} return d(A::\$ss,A::\$sfs);"); });
t(function(){ $n="sfs"; A::$$n="5"; A::$$n=5; return d(A::$sfs); });
t(function(){ $c="A"; $c::$sfs=5; $c::$saf=6; return d(A::$sfs,A::$saf); });
t(function(){ return d(S2::bump(), S2::$v, S2::setv(5), S2::$v); });
