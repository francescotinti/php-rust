<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
class A { public function m() { return 'A.m/' . get_class($this); } }
class B extends A { public function m() { return 'B.m'; } }
$mk = fn() => (new ReflectionMethod('A', 'm'))->getClosure(new B);
t(1, function () use ($mk) { $g = $mk()->bindTo(new A); return $g ? $g() : 'refused'; });
t(2, function () use ($mk) { $g = $mk()->bindTo(new B, 'A'); return $g ? get_class($g) : 'refused'; });
t(3, fn() => $mk()->call(new A));
t(4, function () use ($mk) { $g = Closure::bind($mk(), new A, A::class); return $g ? $g() : 'refused'; });
