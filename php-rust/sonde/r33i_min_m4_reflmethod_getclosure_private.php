<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class P { private function pv($a) { return "pv$a"; } function __call($n, $a) { return "call:$n"; } }
class Q { private function pv($a) { return "pv$a"; } }
class K extends P {}
t('a', fn() => (new ReflectionMethod('P', 'pv'))->getClosure(new K)(1));
t('b', fn() => (new ReflectionMethod('P', 'pv'))->getClosure(new P)(1));
t('c', fn() => (new ReflectionMethod('Q', 'pv'))->getClosure(new Q)(1));
