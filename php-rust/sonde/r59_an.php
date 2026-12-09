<?php
function t($l,$f){ echo "#$l "; try { var_dump($f()); } catch(Throwable $e){ echo get_class($e),':',preg_replace('/, called.*/','',$e->getMessage()),"\n"; } }
t(1, function(){ $c=new class { function m(int $x){} }; $c->m('a'); });
t(2, function(){ $c=new class { static function s(int $x){} }; $c::s([]); });
t(3, function(){ $c=new class { function m(int ...$x){} }; $c->m(1, 'b'); });
t(4, function(){ $c=new class { function m(): int { return 'x'; } }; $c->m(); });
t(5, function(){ $c=new class { function m($a){} }; $c->m(); });
t(6, function(){ $c=new class { public int $p = 0; }; $c->p = 'x'; });
t(7, function(){ $c=new class { function m(int &$x){} }; $v = true; $c->m($v); return $v; });
t(8, function(){ $f=function(int $x){}; $f(true ? null : 1); });
t(9, function(){ $c=new class { function m(float|string &$x){} }; $v = false; $c->m($v); });
t(10, function(){ $c=new class { private function m(){} }; $c->m(); });
t(11, function(){ $c=new class { }; $c->zz(); });
t(12, function(){ $c=new class { const X = 1; }; return $c::Y; });
t(13, function(){ $c=new class { function __construct(int $q = 0){} }; return new $c('s'); });
