<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class P { private function pv() { return 'pv'; } function __call($n, $a) { return "call:$n"; } static function __callStatic($n, $a) { return "cs:$n"; } }
class K extends P { function a() { $v = ['P', 'pv']; return $v(...)(); } function b() { $v = 'K::pv'; return $v(...)(); } function c() { return ['P', 'pv'](...)(); } function d() { return 'P::pv'(...)(); } }
t('a', fn() => (new K)->a()); t('b', fn() => (new K)->b()); t('c', fn() => (new K)->c()); t('d', fn() => (new K)->d());
