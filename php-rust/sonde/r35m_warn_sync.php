<?php
function t($l, $f) { echo "$l: "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
class A { private $p = 'ap'; function m() { return 'A.m'; } static function s() { return 'A.s'; } function g() { return get_class(); } }
class B extends A {}
#[\Deprecated('old')] function dep() { return 1; }
$acts = [
  'unbind method' => fn() => (new A)->m(...)->bindTo(null),
  'internal scope' => fn() => Closure::bind(fn() => 1, null, 'ArrayObject'),
  'closure scope' => fn() => (fn() => 1)->bindTo(null, 'Closure'),
  'static fn obj' => fn() => (static fn() => 1)->bindTo(new A),
  'static function obj' => fn() => (static function () { return 1; })->bindTo(new A),
  'rebind scope' => fn() => (new A)->m(...)->bindTo(new B, 'B'),
  'foreign obj' => fn() => (new B)->m(...)->bindTo(new stdClass),
  'call foreign' => fn() => (new A)->m(...)->call(new stdClass),
  'static method obj' => fn() => A::s(...)->bindTo(new A),
  'bind static' => fn() => Closure::bind(A::s(...), new A),
  'get_class()' => fn() => (new A)->g(),
  'deprecated fn' => fn() => dep(),
  'ok bind' => fn() => (fn() => 1)->bindTo(new A, A::class)(),
];
foreach (['none', 'echo', 'throw', 'false'] as $mode) {
  if ($mode === 'echo') set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
  if ($mode === 'throw') set_error_handler(function ($n, $s) { throw new ErrorException($s, 0, $n); });
  if ($mode === 'false') set_error_handler(function ($n, $s) { echo "[h$n]"; return false; });
  foreach ($acts as $an => $act) {
    if ($mode === 'none' || $mode === 'false') { t("$mode.$an.@", function () use ($act) { $r = @$act(); return is_object($r) ? 'closure' : $r; }); if ($mode === 'none') continue; }
    t("$mode.$an", function () use ($act) { echo '<'; try { $r = $act(); echo '>'; } catch (ErrorException $e) { return 'caught-in-place:' . $e->getMessage(); } return is_object($r) ? 'closure' : $r; });
    t("$mode.$an.twice", function () use ($act) { $n = 0; for ($i = 0; $i < 2; $i++) { try { $act(); echo '.'; } catch (ErrorException $e) { $n++; } } return $n; });
    t("$mode.$an.expr", function () use ($act) { try { return [$act() === null, 'after']; } catch (ErrorException $e) { return 'caught'; } });
  }
  if ($mode !== 'none') restore_error_handler();
}
