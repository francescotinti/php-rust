<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class A{ public int $i=1; public int|float $if=1.5; public mixed $m=1.5; public float|string $fs="s"; public A|float|null $af=null; public string $s="s"; public ?float $nf=null; public float $f=1.5; public static float|string $sfs="s"; public static int $si=1; public array $arr=[1,2]; public float|bool $fb=false; public float|array $fa=[]; }
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
interface KK{const K2=4;}
t(function(){ $f=function(float|string $x=1){ return d($x); }; return $f(); });
t(function(){ $f=function(A|float|null $x=1){ return d($x); }; return $f(); });
t(function(){ $f=function(float|string $x=PHP_INT_MAX){ return d($x); }; return $f(); });
t(function(){ $c=new class{ const float|string K=1; const A|float|null L=2; }; return d($c::K,$c::L); });
t(function(){ $c=new class{ public static float|string $p=1; }; return d($c::$p); });
t(function(){ $c=new class{ public float|bool $p=1; public float|array $q=2; }; return d($c->p,$c->q); });
t(function(){ $c=new class{ function m(float|string $x=1, float|string ...$r){ return d($x,$r); } }; return $c->m(); });
t(function(){ $c=new class{ function m(float|string $x=1){ return d($x); } }; return $c->m(x:3); });
t(function(){ $f=function(float|string $x=1+1){ return d($x); }; return $f(); });
t(function(){ $f=function(float|string $x=KK::K2){ return d($x); }; return $f(); });
t(function(){ $r=new ReflectionFunction(function(float|string $x=1){}); return d($r->getParameters()[0]->getDefaultValue()); });
t(function(){ $r=new ReflectionClass(new class{ public float|string $p=1; }); return d($r->getDefaultProperties()); });
