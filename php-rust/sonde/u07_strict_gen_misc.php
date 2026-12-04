<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function g(float|string $x):Generator{ $y = yield $x; return $y; } function g2():Generator{ yield 1; }
class A{ const float|string K=1.5; public float|string $h { set(float|string $v){ $this->h=$v; } get => $this->h; } public float|bool $h2 { set => $value; }
 function __set($n,$v){} }
enum E:string{case X='x'; const float|string F=2.5; static function f(float|self $x){return $x;}}
t(fn()=>g(5)->current()); t(function(){$o=new A;$o->h=5;return $o->h;}); t(function(){$o=new A;$o->h2=5;return $o->h2;}); t(fn()=>A::K); t(fn()=>E::F);
t(fn()=>E::f(5)); t(fn()=>E::f(E::X)); t(fn()=>E::f("x")); t(function(){static $s; $f=function(float|string $x)use(&$s){$s=$x;}; $f(5); return $s;});
t(fn()=>(function(float|string ...$a){return $a;})(1,2)); t(fn()=>match(true){default=>(fn(float|bool $x)=>$x)(1)});
t(function(){$o=new class{ public float|string $p; }; $o->p=5; return $o->p;}); t(function(){$o=new class(5){ function __construct(public readonly float|string $p){} }; return $o->p;});
t(function(){$o=new class{ public float|string $p=1.0; }; $c=clone $o; $c->p=6; return [$o->p,$c->p];});
t(function(){$f=function(float|string $x){return $x;}; return $f->call(new A,5);}); t(function(){$f=function(float|string $x){return $x;}; return $f->bindTo(null)(5);});
t(function(){$f=function(float|string $x){return $x;}; return $f->__invoke(5);});
