<?php declare(strict_types=1);
function t($l,$f){ echo "#$l "; try { var_dump($f()); } catch(Throwable $e){ echo get_class($e),':',preg_replace('/, called.*/','',$e->getMessage()),"\n"; } }
t(1, function(){ $f=function(float|string $x){ return $x; }; return $f(5); });
t(2, function(){ $f=function(float|string &$x){}; $v=5; $f($v); return $v; });
t(3, function(){ $f=function(float &$x){}; $v=5; $f($v); return $v; });
t(4, function(){ $f=function(float $x){ return $x; }; return $f(5); });
t(5, function(){ $f=function(?float $x){ return $x; }; return $f(5); });
t(6, function(){ $f=function(float|bool $x){ return $x; }; return $f(5); });
t(7, function(){ $f=function(float|array|null $x){ return $x; }; return $f(5); });
t(8, function(){ $f=function(int|float $x){ return $x; }; return $f(5); });
t(9, function(){ $f=function(float|string $x): float|string { return 5; }; return $f(1.0); });
t(10, function(){ $f=function(float|string ...$x){ return $x; }; return $f(5, 6); });
t(11, function(){ $f=function(float|string &...$xs){ $xs[0] = 5; }; $v = 'a'; $f($v); return $v; });
t(12, function(){ $c=new class { public float|string $p = 's'; }; $c->p = 5; return $c->p; });
t(13, function(){ $c=new class { function m(float|string &$x){} }; $v = 5; $c->m($v); return $v; });
t(14, function(){ $c=new class { function m(float|string &$x){} }; $v = true; $c->m($v); return $v; });
t(15, function(){ $f=function(float|string &$x){ $x = 5; }; $c=new class { public float|string $p = 's'; }; $f($c->p); return $c->p; });
