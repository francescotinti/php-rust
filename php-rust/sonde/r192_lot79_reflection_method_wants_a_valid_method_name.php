<?php
set_error_handler(function ($n, $m) { echo "[$n:$m]\n"; return true; });
function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
class TM { function m() {} static function s() {} }
foreach (["", 1, "::", "a::", "::b", "a::b", "TM::m", "TM::zz", "TM", true] as $val) {
  t(fn() => (new ReflectionMethod($val))->name);
  t(fn() => ReflectionMethod::createFromMethodName($val)->name);
}
foreach ([["", ""], [1, ""], ["", 1], ['TM', 'm'], ['TM', 'zz'], [[], 'zz'], [new TM, 's'], ['TM::m', null], [new TM, null]] as [$a, $b]) { t(fn() => (new ReflectionMethod($a, $b))->name); }
t(fn() => (new ReflectionMethod(new TM))->name);
t(fn() => new ReflectionMethod());
t(fn() => new ReflectionMethod('TM', 'm', 3));
