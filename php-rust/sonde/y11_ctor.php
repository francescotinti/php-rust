<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
class A{ public int $i=1; public float|string $fs="5"; public string $s="s"; public mixed $m=1; public int|float $if=1; public ?A $a=null; public A|float|null $af=null; public float|bool $fb=false; public $u=1;
 static float|string $sfs="5"; static string $ss="s"; static int $si=1; static A|float|null $saf=null; static mixed $sm=1; }
function fs(float|string $x){return $x;} function af(A|float|null $x){return $x;} function rfs(float|string &$x){} function fb(float|bool $x){return $x;}
class R1{ public float|string $q; function __construct(public float|string $p=1){ $this->q=$p; } }
class R2{ function __construct(public float|string &$p){} }
class R3{ function __construct(public readonly float|string $p){} }
class R4{ const float|string K=5.0; public float|string $c=self::K; static float|bool $st=1.0; }
class R5{ public readonly float|string $z; function __construct(public float|bool $p){ $this->z=2; } }
class R6{ public float|string $p; public float|string|null $n=null; public array $arr=[]; }
enum E1{ case X; static function f(float|string $v):float|string{ return $v; } }
t(function(){ $o=new R1(5); return d($o->p,$o->q); });
t(function(){ $o=new R1(); return d($o->p,$o->q); });
t(function(){ $x=5; $o=new R2($x); return d($o->p,$x); });
t(function(){ $a=new A; $r=&$a->i; $o=new R1($r); return d($o->p,$a->i); });
t(function(){ $a=new A; $r=&$a->i; $o=new R1(...[&$r]); return d($o->p,$a->i); });
t(function(){ $a=new A; $r=&$a->s; $o=new R1(5); return d($o->p,$o->q); });
t(function(){ $a=new A; $r=&$a->s; try{$o=new R3(5);}catch(\Throwable $e){return get_class($e);} return d($o->p); });
t(function(){ $o=new R3(5); return d($o->p); });
t(function(){ $o=new R3(5); try{$o->p=6;}catch(\Throwable $e){return get_class($e)." ".d($o->p);} return d($o->p); });
t(function(){ $o=new R3(5); $q=clone $o; return d($q->p); });
t(function(){ $o=new R4; return d($o->c, R4::K, R4::$st); });
t(function(){ $o=new R5(5); return d($o->p, $o->z); });
t(function(){ $a=new A; $r=&$a->s; try{$o=new R5(5);}catch(\Throwable $e){return get_class($e);} return d($o->p,$o->z); });
t(function(){ $o=new R6; $o->p=5; return d($o->p); });
t(function(){ $o=new R6; $o->p ??= 5; $o->n ??= 5; return d($o->p,$o->n); });
t(function(){ $o=new R6; $o->n=5; $o->n.="1"; return d($o->n); });
t(function(){ $o=new R6; $o->p=5; $o->p.="1"; $o->p=5; $o->p**=2; return d($o->p); });
t(function(){ $o=new R6; $o->arr[]=5; $o->n=PHP_INT_MAX; return d($o->arr,$o->n); });
t(function(){ enum_exists("E1"); return d(E1::f(5)); });
