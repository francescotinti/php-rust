<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { if (!$f instanceof Closure) return json_encode($f); $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class A { public function m() { return 'A.m/' . get_class($this); } public function n() { return 'A.n'; } protected function o() { return 'A.o'; } public static function s() { return 'A.s/' . static::class; } }
class B extends A { public function m() { return 'B.m'; } protected function o() { return 'B.o'; } public static function s() { return 'B.s'; } }
class C extends B { public function m() { return 'C.m'; } }
class MyAO extends ArrayObject { function count(): int { return 99; } function getArrayCopy(): array { return ['mine']; } }
class MyEx extends Exception { function __toString(): string { return 'mine'; } }
class MyIt extends ArrayIterator { function current(): mixed { return 'cur!'; } }
$i = 0;
foreach ([['A','m'],['A','n'],['A','o'],['A','s'],['B','m'],['B','o'],['B','s'],['B','n']] as [$c, $m]) foreach (['A' => 'A', 'B' => 'B', 'C' => 'C'] as $on => $oc) {
  if (!is_a($oc, $c, true)) continue;
  $mk = fn() => (new ReflectionMethod($c, $m))->getClosure(new $oc);
  t(++$i . "[$c::$m on $on ()]", fn() => $mk()());
  t(++$i . "[$c::$m on $on cc]", fn() => cc($mk()));
  foreach (['A', 'B', 'C'] as $nc) {
    t(++$i . "[$c::$m on $on bindTo($nc)()]", function () use ($mk, $nc) { $g = $mk()->bindTo(new $nc); return $g ? $g() : 'refused'; });
    t(++$i . "[$c::$m on $on bindTo($nc,$nc)]", function () use ($mk, $nc) { return cc($mk()->bindTo(new $nc, $nc)); });
    t(++$i . "[$c::$m on $on bindTo($on,$nc)]", function () use ($mk, $nc, $oc) { return cc($mk()->bindTo(new $oc, $nc)); });
    t(++$i . "[$c::$m on $on call($nc)]", function () use ($mk, $nc) { return $mk()->call(new $nc); });
    t(++$i . "[bind($c::$m on $on,null,$nc)]", function () use ($mk, $nc) { return cc(Closure::bind($mk(), null, $nc)); });
  }
}
foreach ([['ArrayObject','count','MyAO'],['ArrayObject','getArrayCopy','MyAO'],['Exception','__toString','MyEx'],['ArrayIterator','current','MyIt'],['ArrayObject','count','ArrayObject'],['Countable','count','MyAO']] as [$c, $m, $oc]) {
  if ($c === 'Countable') continue;
  $mk = fn() => (new ReflectionMethod($c, $m))->getClosure(new $oc);
  t(++$i . "[$c::$m on $oc cc]", fn() => cc($mk()));
  t(++$i . "[$c::$m on $oc bindTo($oc)]", fn() => cc($mk()->bindTo(new $oc)));
  t(++$i . "[$c::$m on $oc bindTo($c)]", fn() => cc($mk()->bindTo(new $c)));
  t(++$i . "[$c::$m on $oc bindTo($oc,$c)]", fn() => cc($mk()->bindTo(new $oc, $c)));
  t(++$i . "[$c::$m on $oc bindTo($oc,$oc)]", fn() => cc($mk()->bindTo(new $oc, $oc)));
  t(++$i . "[$c::$m on $oc bindTo($c,$c)]", fn() => cc($mk()->bindTo(new $c, $c)));
  t(++$i . "[$c::$m on $oc bindTo($oc,static)]", fn() => cc($mk()->bindTo(new $oc, 'static')));
  t(++$i . "[$c::$m on $oc call($oc)]", function () use ($mk, $oc) { $r = $mk()->call(new $oc); return is_scalar($r) || is_array($r) ? 'ok' : $r; });
  t(++$i . "[$c::$m on $oc call($c)]", function () use ($mk, $c) { $r = $mk()->call(new $c); return is_scalar($r) || is_array($r) ? 'ok' : $r; });
  t(++$i . "[fcc $oc.$m bindTo($oc,$c)]", fn() => cc((new $oc)->$m(...)->bindTo(new $oc, $c)));
  t(++$i . "[fcc $oc.$m bindTo($c)]", fn() => cc((new $oc)->$m(...)->bindTo(new $c)));
  t(++$i . "[fromCallable $oc.$m bindTo($oc,$c)]", fn() => cc(Closure::fromCallable([new $oc, $m])->bindTo(new $oc, $c)));
}
