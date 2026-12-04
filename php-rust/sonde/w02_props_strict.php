<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class A{ public int $i=1; public int|float $if=1.5; public mixed $m=1.5; public float|string $fs="s"; public A|float|null $af=null; public string $s="s"; public ?float $nf=null; public float $f=1.5; public static float|string $sfs="s"; public static int $si=1; public array $arr=[1,2]; public float|bool $fb=false; public float|array $fa=[]; }
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
t(function(){ $o=new A; $o->fs=5; return d($o->fs); });
t(function(){ $o=new A; $o->af=5; return d($o->af); });
t(function(){ $o=new A; $o->fb=5; return d($o->fb); });
t(function(){ $o=new A; $o->fa=5; return d($o->fa); });
t(function(){ A::$sfs=5; return d(A::$sfs); });
t(function(){ A::$sfs=PHP_INT_MIN; return d(A::$sfs); });
t(function(){ $c=new class(5){ public function __construct(public readonly float|string $p){} }; return d($c->p); });
t(function(){ $c=new class{ public readonly float|string $p; function __construct(){ $this->p=5; } }; return d($c->p); });
t(function(){ $c=new class(5){ public function __construct(public float|string $p=1, public A|float $q=2){} }; return d($c->p,$c->q); });
t(function(){ $c=new class{ public float|string $p=1; public A|float|null $q=2; const float|string K=3; }; return d($c->p,$c->q,$c::K); });
t(function(){ $o=new A; $n='fs'; $o->$n=5; return d($o->fs); });
t(function(){ $o=new A; $o->fs=$o->i; return d($o->fs,$o->i); });
t(function(){ $o=new A; $o->fs=$o->i=7; return d($o->fs,$o->i); });
t(function(){ $o=new A; $o->i=$o->fs=7; return d($o->fs,$o->i); });
t(function(){ $o=new A; $x=($o->fs=7); return d($x); });
t(function(){ $o=new A; $p=clone($o,['fs'=>5]); return d($p->fs); });
t(function(){ $o=new A; $o->s=5; return d($o->s); });
t(function(){ $o=new A; $o->fs=true; return d($o->fs); });
t(function(){ $o=new A; $o->fs=null; return d($o->fs); });
t(function(){ $o=new A; [$o->fs,$o->af]=[5,6]; return d($o->fs,$o->af); });
t(function(){ $o=new A; foreach([5] as $o->fs){} return d($o->fs); });
t(function(){ $o=new A; unset($o->fs); $o->fs=5; return d($o->fs); });
t(function(){ $o=new A; $o->fs ??= 5; unset($o->af); $o->af ??= 5; return d($o->fs,$o->af); });
t(function(){ $o=new A; $o->arr[]=5; $o->fa=[5]; return d($o->arr,$o->fa); });
t(function(){ $o=new A; $o->fs=9223372036854775807; return d($o->fs); });
