<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
class A{ public int $i=1; public float|string $fs="5"; public string $s="s"; public mixed $m=1; public int|float $if=1; public ?A $a=null; public A|float|null $af=null; public float|bool $fb=false; public $u=1;
 static float|string $sfs="5"; static string $ss="s"; static int $si=1; static A|float|null $saf=null; static mixed $sm=1; }
function fs(float|string $x){return $x;} function af(A|float|null $x){return $x;} function rfs(float|string &$x){} function fb(float|bool $x){return $x;}

t(function(){ $o=new A; $a=[&$o->i]; return d(fs(...$a), $o->i); });
t(function(){ $o=new A; $a=[&$o->i]; return d(call_user_func_array("fs",$a), $o->i); });
t(function(){ $o=new A; $a=["x"=>&$o->i]; return d(fs(...$a), $o->i); });
t(function(){ $o=new A; $r=&$o->i; return d(fs($r), $o->i); });
t(function(){ $o=new A; $r=&$o->i; return d(af($r), $o->i); });
t(function(){ $o=new A; $r=&$o->i; $f=fs(...); return d($f($r), $o->i); });
t(function(){ $o=new A; $r=&$o->i; return d(call_user_func("fs",$r), $o->i); });
t(function(){ $o=new A; $r=&$o->i; return d(array_map("fs",[&$r]), $o->i); });
t(function(){ $o=new A; foreach($o as $k=>&$v){ if($k==="fs"){ try{$v=5;}catch(\Throwable $e){return get_class($e)." ".d($o->fs);} } } unset($v); return d($o->fs); });
t(function(){ $o=new A; foreach($o as $k=>&$v){} unset($v); try{$o->fs=5;}catch(\Throwable $e){return get_class($e);} return d($o->fs); });
t(function(){ $o=new A; $a=[&$o->s]; $o->fs=&$a[0]; unset($a); try{$o->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($o->s,$o->fs);} return d($o->s,$o->fs); });
t(function(){ $o=new A; $a=[]; $a[0]=&$o->s; $b=$a; $o->fs=&$b[0]; try{$o->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($o->s,$o->fs);} return d($o->s,$o->fs); });
t(function(){ $o=new A; [$o->fs,$o->af]=[5,6]; return d($o->fs,$o->af); });
t(function(){ $o=new A; ["a"=>$o->fs]=["a"=>5]; return d($o->fs); });
t(function(){ $o=new A; $x=5; [$o->fs]=[&$x]; return d($o->fs,$x); });
t(function(){ $o=new A; $x=["fs"=>5]; extract($x); return d(fs($fs)); });
t(function(){ $o=new A; $r=&$o->i; $g=function(float|string ...$x){return $x;}; return d($g($r,$r), $o->i); });
t(function(){ $o=new A; $r=&$o->i; return d(fs(x:$r), $o->i); });
t(function(){ $o=new A; $r=&$o->s; unset($r); $o->fs=5; return d($o->fs,$o->s); });
t(function(){ $o=new A; $r=&$o->fs; try{$r=5;}catch(\Throwable $e){return get_class($e)." ".d($o->fs);} return d($o->fs); });
t(function(){ $o=new A; $a=[&$o->s]; $o->fs=&$a[0]; $f=function($o){ $o->fs=5; }; try{$f($o);}catch(\Throwable $e){return get_class($e)." ".d($o->s,$o->fs);} return d($o->s,$o->fs); });
t(function(){ $o=new A; foreach($o as $k=>&$v){ if($k==="s") break; } $o->fs=&$v; unset($v); try{$o->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($o->s,$o->fs);} return d($o->s,$o->fs); });
