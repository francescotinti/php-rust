<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class A{ public int $i=1; public int|float $if=1.5; public mixed $m=1.5; public float|string $fs="s"; public A|float|null $af=null; public string $s="s"; public ?float $nf=null; public float $f=1.5; public static float|string $sfs="s"; public static int $si=1; public array $arr=[1,2]; public float|bool $fb=false; public float|array $fa=[]; }
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
t(function(){ $f=function(): float|string { return 5; }; return d($f()); });
t(function(){ $f=function(): A|float { return 5; }; return d($f()); });
t(function(){ $f=function(): float|bool { return 5; }; return d($f()); });
t(function(){ $f=function(): float|null|string { return PHP_INT_MAX; }; return d($f()); });
t(function(){ $f=function(): float|array { return -0; }; return d($f()); });
t(function(){ $f=fn(): float|string => 7; return d($f()); });
t(function(){ $f=function(): float|string { $o=new A; return $o->i; }; return d($f()); });
t(function(){ $f=function(): float|string { $o=new A; $r=&$o->i; return $r; }; $v=$f(); return d($v); });
t(function(){ $o=new A; $f=function&() use($o): float|string { return $o->i; }; $v=&$f(); $v2=d($v); return $v2.' '.d($o->i); });
t(function(){ $o=new A; $f=function&() use($o): float|string { $o->i=3; return $o->i; }; $v=$f(); return d($v,$o->i); });
t(function(){ $f=function(): string|bool { return 5; }; return d($f()); });
t(function(){ $f=function(): float|string { return true; }; return d($f()); });
t(function(){ $f=function(): float|string { return null; }; return d($f()); });
t(function(){ $f=function(): static|float { return 5; }; return d($f()); });
t(function(){ $f=function(): iterable|float { return 5; }; return d($f()); });
t(function(){ $f=function(): callable|float { return 5; }; return d($f()); });
t(function(){ $f=function(): float|string { try { return 5; } finally { } }; return d($f()); });
t(function(){ $f=function(): float|string { return match(true){ default=>5 }; }; return d($f()); });
t(function(){ $f=function(int $x): float|string { return $x ?: 9; }; return d($f(0), $f(2)); });
t(function(){ $f=function(): float|false { return 5; }; return d($f()); });
t(function(){ $f=function(): ?float { return 5; }; return d($f()); });
t(function(){ $f=function(): float|string|int { return 5; }; return d($f()); });
