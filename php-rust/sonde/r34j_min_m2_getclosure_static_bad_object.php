<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
class P { private static function pvs() { return 'pvs'; } protected static function prs() { return 'prs'; } }
t(1, fn() => (new ReflectionMethod('P', 'pvs'))->getClosure('P')());
t(2, fn() => (new ReflectionMethod('P', 'prs'))->getClosure(5)());
t(3, fn() => (new ReflectionMethod('P', 'pvs'))->getClosure([])());
