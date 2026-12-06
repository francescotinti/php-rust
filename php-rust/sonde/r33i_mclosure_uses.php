<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class P { public $n = 0; function im($a = 1) { return 'im' . static::class . $a; } static function sm($a = 1) { return 'sm' . static::class . $a; } private function pv($a, $b) { return $a <=> $b; } protected function pt($x) { return $x > 1; }
  function __call($n, $a) { return "c:$n"; } static function __callStatic($n, $a) { return "cs:$n"; }
  function mk() { return [$this->im(...), self::sm(...), static::sm(...), $this->pv(...), $this->pt(...), $this->zz(...), static::zs(...), self::im(...), static::im(...), P::im(...), [$this, 'im'](...), 'P::sm'(...)]; } }
class K extends P { function pt($x) { return $x > 2; } }
$k = new K; $fs = $k->mk();
t(1, fn() => array_map(fn($f) => cc($f), $fs));
t(2, function () use ($fs) { $a = [3, 1, 2]; usort($a, $fs[3]); return $a; }); t(3, fn() => array_values(array_filter([1, 2, 3], $fs[4]))); t(4, fn() => array_map($fs[0], [1, 2])); t(5, fn() => array_map($fs[5], [1])); t(6, fn() => array_map($fs[6], [1]));
t(7, fn() => $fs[0] == $fs[0]); t(8, fn() => $fs[0] === $fs[0]); t(9, fn() => $k->im(...) == $k->im(...)); t(10, fn() => $k->im(...) === $k->im(...)); t(11, fn() => $fs[1] == $fs[2]); t(12, fn() => $fs[7] == $fs[8]); t(13, fn() => $fs[5] == $k->zz(...));
t(14, fn() => array_map(fn($f) => $f(), $fs)); t(15, fn() => array_map(fn($f) => (new ReflectionFunction($f))->getName(), $fs)); t(16, fn() => array_map(fn($f) => Closure::fromCallable($f) === $f, $fs));
t(17, fn() => array_map(fn($f) => cc(Closure::fromCallable($f)), $fs)); t(18, fn() => array_map(fn($f) => is_callable($f) . '/' . ($f instanceof Closure), $fs));
t(19, fn() => array_map(fn($f) => json_encode(@$f->bindTo(new P) !== null), $fs)); t(20, fn() => array_map(fn($f) => json_encode(@$f->bindTo(null) !== null), $fs)); t(21, fn() => array_map(fn($f) => json_encode(@$f->bindTo(new K, P::class) !== null), $fs));
t(22, fn() => array_map(fn($f) => json_encode(@$f->bindTo(new stdClass) !== null), $fs)); t(23, fn() => array_map(fn($f) => (($g = @$f->bindTo(new K)) ? $g() : 'nil'), $fs)); t(24, fn() => array_map(fn($f) => (($g = @$f->bindTo(new P)) ? $g(2) : 'nil'), $fs));
t(25, fn() => array_map(fn($f) => (($g = @$f->bindTo(new P)) ? cc($g) : 'nil'), $fs)); t(26, fn() => array_map(fn($f) => (($g = @$f->bindTo(null)) ? cc($g) : 'nil'), $fs)); t(27, fn() => array_map(fn($f) => (($g = @$f->bindTo(null, 'static')) ? cc($g) : 'nil'), $fs));
t(28, fn() => array_map(fn($f) => (($g = @$f->bindTo(null)) ? $g() : 'nil'), $fs)); t(29, fn() => array_map(fn($f) => @$f->call(new K, 5), $fs)); t(30, fn() => array_map(fn($f) => @$f->call(new P, 5), $fs));
t(31, fn() => $fs[0]->bindTo(new P)); t(32, fn() => $fs[0]->bindTo(null)); t(33, fn() => $fs[1]->bindTo(new P)); t(34, fn() => $fs[0]->bindTo(new stdClass)); t(35, fn() => $fs[0]->bindTo($k, K::class)); t(36, fn() => $fs[5]->bindTo(new P)); t(37, fn() => $fs[6]->bindTo(new P));
t(38, fn() => (new ReflectionMethod('P', 'im'))->getClosure($k)()); t(39, fn() => cc((new ReflectionMethod('P', 'im'))->getClosure($k))); t(40, fn() => cc((new ReflectionMethod('P', 'sm'))->getClosure())); t(41, fn() => cc((new ReflectionMethod('K', 'sm'))->getClosure()));
t(42, fn() => (new ReflectionMethod('K', 'sm'))->getClosure()()); t(43, fn() => cc((new ReflectionMethod('P', 'pv'))->getClosure($k))); t(44, fn() => (new ReflectionMethod('P', 'pv'))->getClosure($k)(1, 2));
t(45, function () use ($fs) { $r = []; foreach ($fs as $f) { $r[] = iterator_to_array(new ArrayIterator(array_map($f, [7]))); } return count($r); });
t(46, function () use ($k) { spl_autoload_register($k->im(...)); $r = class_exists('Nope1'); spl_autoload_unregister($k->im(...)); return [$r, count(spl_autoload_functions())]; });
t(47, function () use ($k) { $old = set_error_handler($k->im(...)); $r = @$undefined_v; restore_error_handler(); return 1; });
t(48, fn() => array_map(fn($f) => get_debug_type($f) . count((array)$f), $fs));
