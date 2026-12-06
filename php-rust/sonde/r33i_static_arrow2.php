<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class P { const C = 'pc'; public $f; static $s = 'ps'; private $pv = 'pv';
  function a1() { return array_map(static fn($x) => $x . self::C . static::class, [1, 2]); }
  function a2() { $a = [3, 1, 2]; usort($a, static fn($x, $y) => $x <=> $y); return $a; }
  function a3() { return array_filter([1, 2, 3], static fn($x) => $x > static::lim()); } static function lim() { return 1; }
  function a4() { $this->f = static fn() => static::$s . parent::class; return ($this->f)(); }
  function a5() { $f = static fn() => fn() => function () { return static::class; }; return $f()()(); }
  function a6() { $f = static fn() => fn() => $this ?? 'x'; return $f()(); }
  function a7() { $f = static fn() => fn() => $this->pv; return $f()(); }
  function a8() { $f = fn() => static fn() => fn() => $this->pv; return $f()()(); }
  function a9() { $f = static fn() => 1; return json_encode(@$f->bindTo($this)) . '|' . json_encode(Closure::bind($f, $this)) . '|'; }
  function a10() { $f = static fn() => static::class; return $f->bindTo(null, K::class)() . '|' . $f->bindTo(null, 'static')(); }
  function a11() { $f = static fn() => 5; return $f->call($this); }
  function a12() { $f = static fn&($x) => $x; return $f(3); }
  function a13() { $f = static fn() => yield static::class; foreach ($f() as $v) return $v; }
  function a14($g = null) { $v = 4; $f = static fn() => $v + 1; return $f(); }
  function a15() { $f = static fn() => func_get_args(); return $f(1, 2); }
  function a16() { $f = static fn(int ...$a) => array_sum($a); return $f(...[1, 2, 3]); }
  function a17() { $f = static fn() => (new ReflectionFunction(fn() => 1))->getClosureThis() === null; return $f(); }
  function a18() { $f = static fn() => self::priv() . static::spriv(); return $f(); } private static function priv() { return 'p'; } private static function spriv() { return 's'; }
  function a19() { $f = static fn() => new static; return get_class($f()); }
  function a20() { $f = static fn() => new self; return get_class($f()); }
  function a21() { $f = static fn() => static::class::C; return $f(); }
  function a22() { $f = static fn() => compact('f'); return count($f()); }
  function a23() { return (static fn() => debug_backtrace()[0]['function'] ?? '?')(); }
  function a24() { return (static fn() => isset(debug_backtrace()[0]['object']) ? 'obj' : 'noobj')(); }
  function a25() { return (fn() => isset(debug_backtrace()[0]['object']) ? 'obj' : 'noobj')(); }
  function a26() { return (static fn() => debug_backtrace()[0]['class'] ?? 'nocls')() . (static fn() => debug_backtrace()[0]['type'] ?? 'notype')(); }
  function a27() { return (static fn() => $this)(); }
  function a28() { return (static fn() => $this->pv)(); }
  function a29() { return (static fn() => fn() => $this->pv)()(); }
  function a30() { return (static fn() => static fn() => static::class)()(); }
  function a31() { $x = static fn() => self::C; return [is_callable($x), $x instanceof Closure, (new ReflectionFunction($x))->isStatic(), (new ReflectionFunction($x))->getClosureThis()]; }
  function a32() { return iterator_to_array((static fn() => yield from [static::class, self::class])()); }
  function a33() { return call_user_func(static fn() => get_called_class()); }
  function a34() { return call_user_func_array(static fn($a, $b) => $a . $b . static::class, ['b' => 2, 'a' => 1]); }
  function a35() { $f = static fn() => $this->im(); return $f(); } function im() { return 'im'; }
  function a36() { $f = static fn() => self::im(); return $f(); }
  function a37() { $f = static fn() => P::im(); return $f(); }
  function a38() { $f = static fn() => static::im(); return $f(); }
  function a39() { $f = static fn() => parent::class; return $f(); }
  function a40() { $f = static fn() => [static::class, 'lim'](); return $f(); }
  function a41() { $f = static fn() => (new static)->im(); return $f(); }
  function a42() { $f = static fn() => self::lim(...)(); return $f(); }
  function a43() { $f = static fn() => $this->lim(...); return $f(); }
  function a44() { $f = static fn() => static::im(...); return $f(); }
}
class K extends P {}
$k = new K;
for ($i = 1; $i <= 44; $i++) { $m = "a$i"; t($i, fn() => $k->$m()); }
const TOPC = static function () { return 7; };
class Q { const F = static function ($x) { return $x * 2; }; public $d = 1; function __construct(public $g = static function () { return 'dflt'; }) {} static function df($h = static function () { return 'h'; }) { return $h(); } }
t(45, fn() => (TOPC)()); t(46, fn() => (Q::F)(4)); t(47, fn() => ((new Q)->g)()); t(48, fn() => Q::df()); t(49, fn() => cc(Q::F)); t(50, fn() => cc((new Q)->g));
