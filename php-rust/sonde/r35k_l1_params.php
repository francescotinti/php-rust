<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { if (!$f instanceof Closure) return json_encode($f); $r = new ReflectionFunction($f); return $r->getName() . '|' . ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class A {
  function ref(&$x, $y = 5) { $x .= 'r'; return [$x, $y]; }
  function vari($a, ...$rest) { return [$a, $rest, func_num_args()]; }
  function typed(int $a, string $b = 'd', ?float $c = null) { return [$a, $b, $c]; }
  function opt($a = 1, $b = 2, $c = 3) { return [$a, $b, $c, func_get_args()]; }
  function req($a, $b, $c) { return [$a, $b, $c]; }
  function gen($a, $b = 2) { yield $a; yield $b; return static::class; }
  function &rr() { return $this->st; } public $st = [1];
  private function priv(int ...$n) { return array_sum($n) . static::class; }
  static function sref(array &$arr, $k, $v = 'v') { $arr[$k] = $v; return count($arr); }
  protected static function sprot($a, $b = 'B') { return "$a$b" . static::class; }
  function refv(&...$r) { foreach ($r as &$q) $q++; return count($r); }
}
class B extends A { function typed(int $a, string $b = 'bd', ?float $c = null) { return 'B.typed'; } function opt($a = 9, $b = 9, $c = 9) { return 'B.opt'; } }
$i = 0;
foreach (['a' => new A, 'b' => new B] as $on => $o) {
  $g = fn($m) => (new ReflectionMethod('A', $m))->getClosure($o);
  t(++$i . "[$on ref var]", function () use ($g) { $v = 'x'; $r = $g('ref')($v); return [$r, $v]; });
  t(++$i . "[$on ref named]", function () use ($g) { $v = 'x'; $r = $g('ref')(...['y' => 1, 'x' => $v]); return [$r, $v]; });
  t(++$i . "[$on ref cufa]", function () use ($g) { $v = 'x'; $r = call_user_func_array($g('ref'), [&$v, 2]); return [$r, $v]; });
  t(++$i . "[$on ref cufa named]", function () use ($g) { $v = 'x'; $r = call_user_func_array($g('ref'), ['y' => 2, 'x' => &$v]); return [$r, $v]; });
  t(++$i . "[$on ref cufa value]", function () use ($g) { $v = 'x'; $r = call_user_func_array($g('ref'), [$v]); return [$r, $v]; });
  t(++$i . "[$on ref cuf]", function () use ($g) { $v = 'x'; $r = call_user_func($g('ref'), $v); return [$r, $v]; });
  t(++$i . "[$on vari]", fn() => $g('vari')(1, 2, 3));
  t(++$i . "[$on vari named]", fn() => $g('vari')(...['a' => 1, 'z' => 3]));
  t(++$i . "[$on vari spread]", fn() => $g('vari')(...[1, 2], ...['k' => 3]));
  t(++$i . "[$on vari none]", fn() => $g('vari')());
  t(++$i . "[$on typed]", fn() => $g('typed')('5', 6, 7));
  t(++$i . "[$on typed bad]", fn() => $g('typed')('x'));
  t(++$i . "[$on typed named]", fn() => $g('typed')(...['c' => 1, 'a' => 2]));
  t(++$i . "[$on typed hole]", fn() => $g('typed')(...['b' => 'q']));
  t(++$i . "[$on typed unknown]", fn() => $g('typed')(1, ...['zz' => 2]));
  t(++$i . "[$on typed overwrite]", fn() => $g('typed')(1, ...['a' => 2]));
  t(++$i . "[$on typed cufa named]", fn() => call_user_func_array($g('typed'), ['b' => 'q', 'a' => 3]));
  t(++$i . "[$on typed cufa hole]", fn() => call_user_func_array($g('typed'), ['b' => 'q']));
  t(++$i . "[$on opt]", fn() => $g('opt')(...['c' => 7]));
  t(++$i . "[$on opt spread]", fn() => $g('opt')(...['b' => 5]));
  t(++$i . "[$on opt surplus]", fn() => $g('opt')(1, 2, 3, 4, 5));
  t(++$i . "[$on req few]", fn() => $g('req')(1));
  t(++$i . "[$on req hole]", fn() => $g('req')(1, ...['c' => 3]));
  t(++$i . "[$on req few line]", function () use ($g) { try { $g('req')(1, 2); } catch (Error $e) { return [get_class($e), $e->getMessage(), $e->getLine() > 0, count($e->getTrace()) > 0, $e->getTrace()[0]['function'] ?? null, $e->getTrace()[0]['class'] ?? null]; } });
  t(++$i . "[$on req hole trace]", function () use ($g) { try { $g('req')(...['c' => 2, 'a' => 1]); } catch (Error $e) { return [get_class($e), $e->getMessage(), $e->getTrace()[0]['function'] ?? null, $e->getTrace()[0]['class'] ?? null, $e->getTrace()[0]['args'] ?? null]; } });
  t(++$i . "[$on gen]", function () use ($g) { $x = $g('gen')(1); $r = iterator_to_array($x); return [$r, $x->getReturn()]; });
  t(++$i . "[$on gen named]", function () use ($g) { $x = $g('gen')(...['b' => 4, 'a' => 3]); return iterator_to_array($x); });
  t(++$i . "[$on gen few]", function () use ($g) { $x = $g('gen')(); return iterator_to_array($x); });
  t(++$i . "[$on gen hole]", function () use ($g) { $x = $g('gen')(...['b' => 1]); return iterator_to_array($x); });
  t(++$i . "[$on gen yield from]", function () use ($g) { $f = function () use ($g) { $r = yield from $g('gen')(8); yield $r; }; return iterator_to_array($f(), false); });
  t(++$i . "[$on rr]", function () use ($g, $o) { $c = $g('rr'); $r = &$c(); $r[] = 2; return $o->st; });
  t(++$i . "[$on priv]", fn() => $g('priv')(1, 2, 3));
  t(++$i . "[$on priv bad]", fn() => $g('priv')(1, 'x'));
  t(++$i . "[$on priv spread]", fn() => $g('priv')(...[4, 5]));
  t(++$i . "[$on sref]", function () use ($g) { $a = []; $c = $g('sref'); $n = $c($a, 'k'); return [$n, $a]; });
  t(++$i . "[$on sref named]", function () use ($g) { $a = []; $c = $g('sref'); $n = call_user_func_array($c, ['k' => 'k', 'arr' => &$a, 'v' => 2]); return [$n, $a]; });
  t(++$i . "[$on sprot]", fn() => $g('sprot')('x'));
  t(++$i . "[$on sprot named]", fn() => $g('sprot')(...['b' => 'y', 'a' => 'x']));
  t(++$i . "[$on sprot hole]", fn() => $g('sprot')(...['b' => 'y']));
  t(++$i . "[$on refv]", function () use ($g) { $a = 1; $b = 2; $n = $g('refv')($a, $b); return [$n, $a, $b]; });
  t(++$i . "[$on map typed]", fn() => array_map($g('typed'), [1, 2], ['a', 'b']));
  t(++$i . "[$on map req]", fn() => array_map($g('req'), [1], [2], [3]));
  t(++$i . "[$on map few]", fn() => array_map($g('req'), [1]));
  t(++$i . "[$on usort]", function () use ($g) { $a = [3, 1, 2]; usort($a, (new ReflectionMethod('A', 'cmp'))->getClosure(new A)); return $a; });
  t(++$i . "[$on filter]", fn() => array_filter([1, 0, 2], $g('opt')));
  t(++$i . "[$on reflect params]", function () use ($g) { $r = new ReflectionFunction($g('typed')); return [$r->getNumberOfParameters(), $r->getNumberOfRequiredParameters(), array_map(fn($p) => $p->name . ($p->isOptional() ? '?' : '') . ($p->isDefaultValueAvailable() ? '=' . json_encode($p->getDefaultValue()) : ''), $r->getParameters())]; });
  t(++$i . "[$on invoke typed]", fn() => (new ReflectionMethod('A', 'typed'))->invoke($o, 1, 'z'));
  t(++$i . "[$on invokeArgs typed]", fn() => (new ReflectionMethod('A', 'typed'))->invokeArgs($o, [1, 'z', 2]));
  t(++$i . "[$on invoke opt]", fn() => (new ReflectionMethod('A', 'opt'))->invoke($o));
  t(++$i . "[$on invoke priv]", fn() => (new ReflectionMethod('A', 'priv'))->invoke($o, 3, 4));
  t(++$i . "[$on invoke sprot]", fn() => (new ReflectionMethod('A', 'sprot'))->invoke(null, 'q'));
  t(++$i . "[$on invoke sprot obj]", fn() => (new ReflectionMethod('A', 'sprot'))->invoke($o, 'q'));
  t(++$i . "[$on invoke gen]", fn() => iterator_to_array((new ReflectionMethod('A', 'gen'))->invoke($o, 5)));
  t(++$i . "[$on invoke few]", fn() => (new ReflectionMethod('A', 'req'))->invoke($o, 1));
  t(++$i . "[$on invoke wrong]", fn() => (new ReflectionMethod('A', 'req'))->invoke(new stdClass, 1, 2, 3));
  t(++$i . "[$on invoke null]", fn() => (new ReflectionMethod('A', 'req'))->invoke(null, 1, 2, 3));
}
