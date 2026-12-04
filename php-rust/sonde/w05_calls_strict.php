<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class A{ public int $i=1; public int|float $if=1.5; public mixed $m=1.5; public float|string $fs="s"; public A|float|null $af=null; public string $s="s"; public ?float $nf=null; public float $f=1.5; public static float|string $sfs="s"; public static int $si=1; public array $arr=[1,2]; public float|bool $fb=false; public float|array $fa=[]; }
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
t(function(){ $f=function(float|string $x){ return d($x); }; return $f(5); });
t(function(){ $f=function(float|string ...$xs){ return d($xs); }; return $f(1,"a",2); });
t(function(){ $f=function(float|string $a, A|float ...$xs){ return d($a,$xs); }; return $f(...[1,2,3]); });
t(function(){ $f=function(float|string $a, float|bool $b){ return d($a,$b); }; return $f(b:1,a:2); });
t(function(){ $f=function(float|string ...$xs){ return d($xs); }; return $f(a:1,b:2); });
t(function(){ $g=strrev(...); $f=(function(float|string $x){ return d($x); })(...); return $f(5); });
t(function(){ $c=new class{ function __call($n,$a){ return $this->r(...$a); } function r(float|string $x){ return d($x);} }; return $c->zz(5); });
t(function(){ $c=new class{ static function __callStatic($n,$a){ return static::r(...$a); } static function r(float|string $x){ return d($x);} }; return $c::zz(5); });
t(function(){ $c=new class{ function __invoke(float|string $x){ return d($x);} }; return $c(5); });
t(function(){ $c=new class{ function __invoke(float|string $x){ return d($x);} }; return $c->__invoke(5); });
t(function(){ $f=function(float|string $x){ return d($x); }; return call_user_func($f,5); });
t(function(){ $f=function(float|string $x){ return d($x); }; return call_user_func_array($f,[5]); });
t(function(){ $f=function(float|string $x){ return d($x); }; return call_user_func_array($f,['x'=>5]); });
t(function(){ $f=function(float|string $x){ return d($x); }; return $f->call(new A,5); });
t(function(){ $f=function(float|string $x){ return d($x); }; return Closure::bind($f,null,null)(5); });
t(function(){ $f=function(float|string $x){ return d($x); }; return $f->__invoke(5); });
t(function(){ $c=new class{ function m(self|float $x){ return d($x);} static function s(self|float|null $x){ return d($x);} }; return $c->m(5).$c::s(6); });
t(function(){ $f=function(float|string $x){ $x=5; return d($x); }; return $f("a"); });
t(function(){ $f=function(float|string $x, $y){ return d($x,$y); }; $v=5; return $f($v,$v); });
t(function(){ $f=function(float|string $x){ return d(func_get_args(),$x); }; return $f(5); });
t(function(){ $f=function(float|string $x){ return d($x); }; $o=new A; $r=&$o->i; return $f($r).d($o->i); });
t(function(){ $f=function(float|string $x){ return d($x); }; $o=new A; return $f($o->i).d($o->i); });
t(function(){ $f=function(float|string $x){ return d($x); }; $a=[5]; $r=&$a[0]; return $f($a[0]).d($a); });
