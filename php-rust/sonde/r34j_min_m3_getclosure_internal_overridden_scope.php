<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
class MyAO extends ArrayObject { function count(): int { return 99; } }
$mk = fn() => (new ReflectionMethod('ArrayObject', 'count'))->getClosure(new MyAO([1]));
t(1, function () use ($mk) { $g = $mk()->bindTo(new MyAO([1, 2]), 'ArrayObject'); return $g ? get_class($g) : 'refused'; });
t(2, function () use ($mk) { $g = $mk()->bindTo(new MyAO([1, 2]), ArrayObject::class); return $g ? (new ReflectionFunction($g))->getClosureScopeClass()->name : 'refused'; });
