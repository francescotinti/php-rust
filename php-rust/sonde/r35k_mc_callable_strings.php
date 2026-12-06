<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { if (!$f instanceof Closure) return json_encode($f); $r = new ReflectionFunction($f); return $r->getName() . '|' . ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class G { public function who() { return 'G.who/' . static::class; } static function sw() { return 'G.sw/' . static::class; } }
class A extends G { private function gp() { return 'A.gp'; } static function sw() { return 'A.sw>' . parent::sw(); } public function who() { return 'A.who>' . parent::who(); }
  function body($k) { switch ($k) {
    case 'cufstatic': return call_user_func('static::sw');
    case 'cufself': return call_user_func('self::sw');
    case 'cufparent': return call_user_func('parent::sw');
    case 'cufarr': return call_user_func([$this, 'parent::who']);
    case 'cufarrself': return call_user_func([$this, 'self::who']);
    case 'cufastatic': return call_user_func(['static', 'sw']);
    case 'cufaself': return call_user_func(['self', 'sw']);
    case 'cufaparent': return call_user_func(['parent', 'sw']);
    case 'fcs': return Closure::fromCallable('self::sw')();
    case 'fcst': return Closure::fromCallable('static::sw')();
    case 'fcp': return Closure::fromCallable('parent::sw')();
    case 'isc': return [is_callable('self::gp'), is_callable('static::sw'), is_callable('parent::who'), is_callable([$this, 'gp']), is_callable(['self', 'gp'])];
    case 'map': return array_map('self::sw', [1]);
    case 'mapst': return array_map('static::sw', [1]);
    case 'cufa': return call_user_func_array('static::sw', []);
    case 'usort': $a = [2, 1]; usort($a, 'self::cmp'); return $a;
    case 'usort2': $a = [2, 1]; usort($a, ['static', 'cmp']); return $a;
    case 'new': $c = 'static'; return get_class(new static) . static::class;
  } }
  static function cmp($a, $b) { return $a <=> $b; }
  static function sbody($k) { return (new static)->body($k); }
}
class B extends A { static function sw() { return 'B.sw>' . parent::sw(); } }
$i = 0;
$ks = ['cufstatic', 'cufself', 'cufparent', 'cufarr', 'cufarrself', 'cufastatic', 'cufaself', 'cufaparent', 'fcs', 'fcst', 'fcp', 'isc', 'map', 'mapst', 'cufa', 'usort', 'usort2', 'new'];
foreach (['a' => new A, 'b' => new B] as $on => $o) foreach ($ks as $k) {
  t(++$i . "[direct $on $k]", fn() => $o->body($k));
  t(++$i . "[fcc $on $k]", fn() => $o->body(...)($k));
  t(++$i . "[fromCallable $on $k]", fn() => Closure::fromCallable([$o, 'body'])($k));
  t(++$i . "[cuf arr $on $k]", fn() => call_user_func([$o, 'body'], $k));
  t(++$i . "[cuf fcc $on $k]", fn() => call_user_func($o->body(...), $k));
  t(++$i . "[map fcc $on $k]", fn() => array_map($o->body(...), [$k])[0]);
  t(++$i . "[getClosure $on $k]", fn() => (new ReflectionMethod('A', 'body'))->getClosure($o)($k));
  t(++$i . "[invoke $on $k]", fn() => (new ReflectionMethod('A', 'body'))->invoke($o, $k));
  t(++$i . "[static fcc $on $k]", fn() => $o::sbody(...)($k));
  t(++$i . "[bound closure $on $k]", fn() => Closure::bind(fn() => $this->body($k), $o, A::class)());
  t(++$i . "[fcc bindTo $on $k]", fn() => $o->body(...)->bindTo(new B)($k));
}
