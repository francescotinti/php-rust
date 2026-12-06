<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class P { static function mk() { return fn() => static::class; } function imk() { return function () { return get_called_class(); }; } static function smk() { return static function () { return static::class; }; } }
class K extends P {}
$a = K::mk(); $b = (new K)->imk(); $c = K::smk();
t(1, fn() => cc($a)); t(2, fn() => cc($a->bindTo(null))); t(3, fn() => cc(Closure::bind($a, null))); t(4, fn() => cc($a->bindTo(null, 'static'))); t(5, fn() => cc($a->bindTo(null, P::class))); t(6, fn() => cc($a->bindTo(null, K::class)));
t(7, fn() => cc($b)); t(8, fn() => cc($b->bindTo(null))); t(9, fn() => cc($b->bindTo(null, 'static'))); t(10, fn() => cc($b->bindTo(new P))); t(11, fn() => cc($b->bindTo(new P)->bindTo(null))); t(12, fn() => cc($b->bindTo(null, P::class)));
t(13, fn() => cc($c)); t(14, fn() => cc($c->bindTo(null))); t(15, fn() => cc($c->bindTo(null, 'static'))); t(16, fn() => cc($c->bindTo(null, P::class))); t(17, fn() => cc($a->bindTo(null)->bindTo(null))); t(18, fn() => cc(Closure::fromCallable($a->bindTo(null))));
t(19, fn() => cc(clone $a)); t(20, fn() => cc($a->bindTo(new K)->bindTo(null))); t(21, fn() => (new ReflectionFunction($a->bindTo(null)))->getClosureCalledClass()->name); t(22, fn() => (new ReflectionFunction($b->bindTo(null)))->getClosureCalledClass()->getName());
