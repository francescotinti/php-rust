<?php
function t($l, $f) { echo "$l: "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
class A { function m() { return 'A.m'; } static function s() { return 'A.s'; } function g() { return get_class(); } }
class B extends A {}
function w() { return "5 apples" + 1; }
function nt() { $a = []; return $a['nokey'] ?? @$a['x'] . $a['nokey2']; }
$binds = [
  'unbind' => fn() => (new A)->m(...)->bindTo(null),
  'internal' => fn() => (fn() => 1)->bindTo(null, 'ArrayObject'),
  'static fn' => fn() => (static fn() => 1)->bindTo(new A),
  'static function' => fn() => (static function () { return 1; })->bindTo(new A),
  'rebind' => fn() => (new A)->m(...)->bindTo(new B, 'B'),
  'call' => fn() => (new A)->m(...)->call(new stdClass),
  'ok' => fn() => (fn() => 1)->bindTo(new A) !== null,
];
$shapes = [
  'stmt before' => fn($b) => function () use ($b) { $x = w(); return [$x, $b() === null]; },
  'two before' => fn($b) => function () use ($b) { $x = w(); $y = nt(); return [$x, $b() === null]; },
  'same expr' => fn($b) => fn() => [w(), $b() === null, w()],
  'arg' => fn($b) => fn() => max(w(), 1, (int) ($b() === null), w()),
  'after' => fn($b) => function () use ($b) { $r = $b() === null; $x = w(); return [$r, $x]; },
  'twice' => fn($b) => function () use ($b) { $r = [$b() === null, $b() === null]; return $r; },
  'twice pending' => fn($b) => function () use ($b) { $x = w(); $r = [$b() === null, w(), $b() === null]; return $r; },
  'echo between' => fn($b) => function () use ($b) { $x = w(); echo '|'; $r = $b() === null; echo '|'; return $r; },
  'in callback' => fn($b) => fn() => array_map(fn($i) => [w(), $b() === null], [1, 2]),
  'interp' => fn($b) => fn() => "a" . w() . "b" . json_encode($b() === null) . "c",
  'ternary' => fn($b) => fn() => w() ? ($b() === null ? 'refused' : 'bound') : 'no',
  'silenced part' => fn($b) => fn() => [@w(), $b() === null],
  'silenced bind' => fn($b) => fn() => [w(), @$b() === null],
];
foreach (['none', 'echo', 'throw', 'false', 'line'] as $mode) {
  if ($mode === 'echo') set_error_handler(function ($n, $s) { echo "[E$n:" . substr($s, 0, 24) . "]"; return true; });
  if ($mode === 'throw') set_error_handler(function ($n, $s) { throw new ErrorException(substr($s, 0, 24), 0, $n); });
  if ($mode === 'false') set_error_handler(function ($n, $s) { echo "[h$n]"; return false; });
  if ($mode === 'line') set_error_handler(function ($n, $s, $f, $l) { echo "[L$l:$n]"; return true; });
  foreach ($binds as $bn => $b) foreach ($shapes as $sn => $mk) t("$mode.$bn.$sn", $mk($b));
  if ($mode !== 'none') restore_error_handler();
}
