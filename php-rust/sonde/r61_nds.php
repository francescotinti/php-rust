<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$n:$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
#[\NoDiscard] function nd(): int { return 1; }
class C { #[\NoDiscard] static function s(): int { return 2; } #[\NoDiscard] function m(): int { return 3; } function __call($n, $a) { return $this->m(); } static function __callStatic($n, $a) { return 1; } #[\NoDiscard] function gen() { yield 1; } }
interface I { #[\NoDiscard] function im(): int; }
class D implements I { function im(): int { return 1; } }
class E2 extends C { function m(): int { return 5; } }
t(1, function(){ $c = new C; $c?->m(); $c->zz(); C::yy(); return 1; });
t(2, function(){ (new D)->im(); (new E2)->m(); E2::s(); return 1; });
t(3, function(){ $c = new C; $c->gen(); foreach ($c->gen() as $v) {} [$c, 'm'](); return 1; });
t(4, function(){ $m = 'm'; $c = new C; $c->$m(); $s = 's'; C::$s(); $k = 'C'; $k::s(); return 1; });
t(5, function(){ nd(...); (nd(...))(); new C; (fn() => nd())(); return 1; });
t(6, function(){ $r = (new ReflectionFunction('nd')); $r->invoke(); return count($r->getAttributes()); });
t(7, function(){ $a = [1]; usort($a, fn($x, $y) => nd()); array_walk($a, 'nd'); return 1; });
t(8, function(){ match(true) { default => nd() }; nd() && print("x"); true && nd(); return 1; });
t(9, function(){ $f = function() { nd(); return nd(); }; $f(); echo nd(); return 1; });
t(10, function(){ try { nd(); } finally { nd(); } switch (nd()) { default: nd(); } return 1; });
t(11, function(){ $x = 1 |> (fn($v) => nd()); 1 |> (fn($v) => nd()); nd() |> intval(...); return 1; });
