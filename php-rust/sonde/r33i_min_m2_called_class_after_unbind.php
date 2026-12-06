<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class P { static function mk() { return fn() => 1; } function imk() { return function () { return 1; }; } static function smk() { return static function () { return 1; }; } }
class K extends P {}
t('a', fn() => (new ReflectionFunction(K::mk()->bindTo(null)))->getClosureCalledClass()->name);
t('b', fn() => (new ReflectionFunction((new K)->imk()->bindTo(null)))->getClosureCalledClass()->name);
t('c', fn() => (new ReflectionFunction(K::smk()->bindTo(null, 'static')))->getClosureCalledClass()->name);
t('d', fn() => (new ReflectionFunction(Closure::bind(K::mk(), null)))->getClosureCalledClass()->name);
t('e', fn() => (new ReflectionFunction((new K)->imk()->bindTo(new P)->bindTo(null)))->getClosureCalledClass()->name);
