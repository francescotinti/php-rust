<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class K {}
$k = new K;
t('a', fn() => Closure::bind(fn() => get_class(), $k)());
t('b', fn() => (function () { return get_class(); })->bindTo($k)());
t('c', fn() => Closure::bind(fn() => (static fn() => get_class())(), $k)());
t('d', fn() => Closure::bind(fn() => eval('return get_class();'), $k)());
t('e', fn() => (function () { return get_class(); })->bindTo(new stdClass)());
t('f', fn() => Closure::bind(function () { yield get_class(); }, $k)()->current());
