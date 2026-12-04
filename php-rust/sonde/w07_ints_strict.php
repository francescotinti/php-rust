<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class A{ public int $i=1; public int|float $if=1.5; public mixed $m=1.5; public float|string $fs="s"; public A|float|null $af=null; public string $s="s"; public ?float $nf=null; public float $f=1.5; public static float|string $sfs="s"; public static int $si=1; public array $arr=[1,2]; public float|bool $fb=false; public float|array $fa=[]; }
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
t(function(){ $f=function(float|string $x){ return d($x); }; return $f(9007199254740993); });
t(function(){ $f=function(float|string $x){ return d($x); }; return $f(PHP_INT_MAX); });
t(function(){ $f=function(float|string $x){ return d($x); }; return $f(PHP_INT_MIN); });
t(function(){ $f=function(float|string $x){ return d($x); }; return $f(-0); });
t(function(){ $f=function(float|string $x){ return d($x); }; return $f(0); });
t(function(){ $f=function(float|bool $x){ return d($x); }; return $f(0).$f(1); });
t(function(){ $f=function(A|float $x){ return d($x); }; return $f(-9007199254740993); });
t(function(){ $o=new A; $o->fs=9007199254740993; return d($o->fs); });
t(function(){ $f=function(): float|string { return 9007199254740993; }; return d($f()); });
t(function(){ $f=function(float $x){ return d($x); }; return $f(9007199254740993); });
t(function(){ $f=function(float|string $x){ return d($x); }; return $f(0x7FFFFFFFFFFFFFFF); });
t(function(){ $f=function(float|string $x){ return d($x); }; return $f(1<<62); });
t(function(){ $f=function(float|string $x){ return d($x); }; return $f(PHP_INT_MAX+1); });
t(function(){ $f=function(float|string $x){ return d($x); }; return $f(intdiv(10,2)); });
t(function(){ $f=function(float|string $x){ return d($x); }; return $f(5%3); });
t(function(){ $f=function(float|string $x){ return d($x); }; return $f(strlen("abc")); });
t(function(){ $f=function(float|string $x){ return d($x); }; return $f(match(1){1=>5}); });
t(function(){ $f=function(float|string $x){ return d($x); }; return $f(true ? 5 : "a"); });
t(function(){ $f=function(float|string $x){ return d($x); }; return $f((int)"12"); });
t(function(){ $f=function(float|string|null $x){ return d($x); }; return $f(count([1])); });
