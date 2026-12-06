<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { if (!$f instanceof Closure) return json_encode($f); $r = new ReflectionFunction($f); return $r->getName() . '|' . ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class A { public $pub = 1; function m(int $a, &$b, ...$c) { return 'A.m'; } static function s(?A $x = null, string|int $y = 'd'): static { return new static; } private function p() { return 'A.p/' . static::class; } function &r() { static $z = 1; return $z; } function g() { yield 1; } }
class B extends A { function m(int $a, &$b, ...$c) { return 'B.m'; } private function p() { return 'B.p'; } }
function dump($v) { ob_start(); var_dump($v); return preg_replace('/#\d+/', '#N', ob_get_clean()); }
function pr($v) { return preg_replace('/#\d+/', '#N', print_r($v, true)); }
$i = 0;
foreach (['m', 's', 'p', 'r', 'g'] as $mn) foreach (['a' => new A, 'b' => new B] as $on => $o) {
  $mk = fn() => (new ReflectionMethod('A', $mn))->getClosure($o);
  t(++$i . "[dump $on $mn]", fn() => dump($mk()));
  t(++$i . "[print_r $on $mn]", fn() => pr($mk()));
  t(++$i . "[rf $on $mn]", function () use ($mk) { $r = new ReflectionFunction($mk()); return [$r->getName(), $r->getShortName(), $r->isClosure(), $r->isVariadic(), $r->returnsReference(), $r->isGenerator(), $r->getNumberOfParameters(), $r->getNumberOfRequiredParameters(), (string) $r->getReturnType(), $r->isUserDefined(), $r->isInternal(), $r->getStartLine() > 0, basename((string) $r->getFileName()), $r->isAnonymous()]; });
  t(++$i . "[rf params $on $mn]", function () use ($mk) { $r = new ReflectionFunction($mk()); return array_map(fn($p) => [(string) $p->getType(), $p->name, $p->isPassedByReference(), $p->isVariadic(), $p->isOptional(), $p->getPosition(), $p->allowsNull()], $r->getParameters()); });
  t(++$i . "[forms $on $mn]", function () use ($mk, $mn) { $c = $mk(); if ($mn === 'm') return 'skip'; $x = [$c(), $c->__invoke(), call_user_func($c), Closure::fromCallable($c)(), $c(...)(), (new ReflectionFunction($c))->invoke(), [$c, '__invoke']()]; return array_map(fn($v) => is_object($v) ? get_class($v) : $v, $x); });
  t(++$i . "[eq $on $mn]", function () use ($mk) { $c = $mk(); $d = $mk(); return [$c == $d, $c === $d, $c == $c, Closure::fromCallable($c) === $c, $c instanceof Closure, is_callable($c), gettype($c), get_class($c)]; });
  t(++$i . "[misc $on $mn]", function () use ($mk) { $c = $mk(); return [method_exists($c, '__invoke'), method_exists($c, 'bindTo'), is_object($c), (array) $c === [] ? 'empty' : array_keys((array) $c), json_encode($c), count(get_object_vars($c))]; });
  t(++$i . "[serialize $on $mn]", fn() => serialize($mk()));
  t(++$i . "[clone $on $mn]", function () use ($mk) { $c = clone $mk(); return cc($c); });
  t(++$i . "[bind scopes $on $mn]", function () use ($mk) { $c = $mk(); $r = []; foreach (['A', 'B', 'static', 'stdClass'] as $sc) { $d = Closure::bind($c, null, $sc); $r[] = $d ? cc($d) : null; $d = Closure::bind($c, new B, $sc); $r[] = $d ? cc($d) : null; } return $r; });
  t(++$i . "[debug_zval/str $on $mn]", fn() => (string) $mk());
  t(++$i . "[iterable/array cast $on $mn]", fn() => [is_iterable($mk()), is_countable($mk()), (bool) $mk(), var_export($mk() instanceof Closure, true)]);
  t(++$i . "[export $on $mn]", fn() => preg_replace('/#\d+/', '#N', var_export($mk(), true)));
}
