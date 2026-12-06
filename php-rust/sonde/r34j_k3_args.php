<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { if (!$f instanceof Closure) return json_encode($f); $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class P { public static function pus($a = 0) { return "pus$a/" . static::class; } protected static function prs($a = 0) { return "prs$a/" . static::class; } private static function pvs($a = 0) { return "pvs$a/" . static::class; } public function pui($a = 0) { return "pui$a/" . static::class; } protected function pri($a = 0) { return "pri$a"; } private function pvi($a = 0) { return "pvi$a"; }
  static function inS($m, $arg) { return (new ReflectionMethod('P', $m))->getClosure($arg); } function inI($m, $arg) { return (new ReflectionMethod('P', $m))->getClosure($arg); } }
class K extends P { public static function pus($a = 0) { return "K.pus$a"; } public function pui($a = 0) { return "K.pui$a"; } }
class U { }
function g() { yield 1; }
$i = 0;
$args = ['str' => fn() => 'K', 'strP' => fn() => 'P', 'int' => fn() => 5, 'arr' => fn() => [], 'true' => fn() => true, 'float' => fn() => 1.5, 'clo' => fn() => fn() => 1, 'gen' => fn() => g(), 'U' => fn() => new U, 'K' => fn() => new K, 'P' => fn() => new P, 'null' => fn() => null, 'std' => fn() => new stdClass, 'ao' => fn() => new ArrayObject];
foreach (['pus', 'prs', 'pvs', 'pui', 'pri', 'pvi'] as $m) foreach ($args as $an => $mk) {
  t(++$i . "[P::$m gc($an)]", function () use ($m, $mk) { $f = (new ReflectionMethod('P', $m))->getClosure($mk()); return $f instanceof Closure ? $f(1) : gettype($f); });
  t(++$i . "[K::$m gc($an)]", function () use ($m, $mk) { $f = (new ReflectionMethod('K', $m))->getClosure($mk()); return $f instanceof Closure ? cc($f) : gettype($f); });
  t(++$i . "[P::$m inS($an)]", function () use ($m, $mk) { $f = K::inS($m, $mk()); return $f instanceof Closure ? $f(2) : gettype($f); });
  t(++$i . "[P::$m inI($an)]", function () use ($m, $mk) { $f = (new K)->inI($m, $mk()); return $f instanceof Closure ? $f(3) . '|' . cc($f) : gettype($f); });
  t(++$i . "[obj rm $m gc($an)]", function () use ($m, $mk) { $f = (new ReflectionObject(new K))->getMethod($m)->getClosure($mk()); return $f instanceof Closure ? $f(4) : gettype($f); });
}
