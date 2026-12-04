<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
class A{ public int $i=1; public float|string $fs="5"; public string $s="s"; public mixed $m=1; public int|float $if=1; public ?A $a=null; public A|float|null $af=null; public float|bool $fb=false; public $u=1;
 static float|string $sfs="5"; static string $ss="s"; static int $si=1; static A|float|null $saf=null; static mixed $sm=1; }
function fs(float|string $x){return $x;} function af(A|float|null $x){return $x;} function rfs(float|string &$x){} function fb(float|bool $x){return $x;}

t(function(){ $o=new A; $x=&$o->i; $f=function() use (&$x){ return fs($x); }; return d($f(),$o->i); });
t(function(){ $o=new A; $x=&$o->i; $f=fn()=>fs($x); return d($f(),$o->i); });
t(function(){ $o=new A; $f=function():float|string{ return $this->i; }; return d($f->call($o),$o->i); });
t(function(){ $o=new A; $f=fn():float|string=>$o->i; return d($f(),$o->i); });
t(function(){ $o=new A; $f=function() use ($o):A|float|null { return $o->if; }; return d($f(),$o->if); });
t(function(){ $o=new A; $r=&$o->i; $f=function() use (&$r):float|string { return $r; }; return d($f(),$o->i); });
t(function(){ $o=new A; $f=function &() use ($o):float|string { return $o->fs; }; $r=&$f(); try{$r=5;}catch(\Throwable $e){return get_class($e)." ".d($o->fs);} return d($o->fs); });
t(function(){ $o=new A; $f=function &() use ($o):float|string { return $o->i; }; try{$r=&$f();}catch(\Throwable $e){return get_class($e)." ".d($o->i);} return d($o->i,$r); });
t(function(){ $o=new A; $f=function &() use ($o):int|float { return $o->i; }; try{$r=&$f(); $r=7;}catch(\Throwable $e){return get_class($e)." ".d($o->i);} return d($o->i,$r); });
t(function(){ global $G; $G=new A; $h=function(){ global $G; $x=&$G->i; return fs($x); }; return d($h(),$G->i); });
t(function(){ $h=function():float|string{ static $v=5; return $v; }; return d($h(),$h()); });
t(function(){ $h=function():float|string{ static $o; $o??=new A; $r=&$o->i; return $r; }; return d($h(),$h()); });
t(function(){ $g=(function():\Generator{ $x=yield; return fs($x); })(); $g->current(); $o=new A; $r=&$o->i; $g->send($r); return d($g->getReturn(),$o->i); });
t(function(){ $g=(function(float|string $a):\Generator{ yield $a; })(5); return d($g->current()); });
t(function(){ $o=new A; $g=(function() use($o):\Generator{ $o->fs=yield; })(); $g->current(); $g->send(5); return d($o->fs); });
t(function(){ $o=new A; $g=(function() use($o):\Generator{ $r=&$o->s; $o->fs=yield; })(); $g->current(); try{$g->send(5);}catch(\Throwable $e){return get_class($e)." ".d($o->fs);} return d($o->fs); });
t(function(){ $o=new A; $g=(function() use($o):\Generator{ $r=&$o->s; yield 1; yield 2; })(); $g->current(); try{$o->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($o->fs);} return d($o->fs); });
t(function(){ $o=new A; $g=(function() use($o):\Generator{ $r=&$o->s; yield 1; yield 2; })(); $g->current(); unset($g); try{$o->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($o->fs);} return d($o->fs); });
