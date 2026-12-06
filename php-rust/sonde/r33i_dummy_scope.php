<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class P { public $v = 7; private $pv = 8; function im() { return static::class; } static function sm() { return static::class; } }
class K extends P {}
$k = new K;
$top = fn() => get_class();
$topf = function () { return get_class(); };
t(1, fn() => Closure::bind($top, $k)()); t(2, fn() => Closure::bind($topf, $k)()); t(3, fn() => $topf->bindTo($k)()); t(4, fn() => $topf->call($k));
t(5, fn() => Closure::bind(fn() => self::class, $k)()); t(6, fn() => Closure::bind(fn() => static::class, $k)()); t(7, fn() => Closure::bind(fn() => get_called_class(), $k)());
t(8, fn() => Closure::bind(fn() => get_class($this), $k)()); t(9, fn() => Closure::bind(fn() => $this->v, $k)()); t(10, fn() => Closure::bind(fn() => $this->pv, $k)());
t(11, fn() => cc(Closure::bind(fn() => 1, $k))); t(12, fn() => cc($topf->bindTo($k))); t(13, fn() => cc(Closure::bind(fn() => 1, $k, null)));
t(14, fn() => Closure::bind(fn() => get_parent_class(), $k)()); t(15, fn() => Closure::bind(fn() => $this->im(), $k)()); t(16, fn() => Closure::bind(fn() => K::sm(), $k)());
t(17, fn() => Closure::bind(fn() => P::im(), $k)()); t(18, fn() => Closure::bind(fn() => (fn() => get_class())(), $k)()); t(19, fn() => Closure::bind(fn() => (static fn() => get_class())(), $k)());
t(20, fn() => Closure::bind(function () { return (function () { return get_class(); })(); }, $k)());
function mk() { return function () { return get_class(); }; }
t(21, fn() => mk()()); t(22, fn() => mk()->bindTo($k)()); t(23, fn() => mk()->bindTo($k, K::class)()); t(24, fn() => mk()->bindTo($k, P::class)()); t(25, fn() => mk()->bindTo(null, P::class)());
t(26, fn() => mk()->bindTo($k, 'static')()); t(27, fn() => mk()->bindTo($k, $k)()); t(28, fn() => mk()->bindTo($k, new P)()); t(29, fn() => mk()->bindTo(new stdClass)());
t(30, fn() => mk()->bindTo($k, 'Closure')()); t(31, fn() => mk()->bindTo($k, 'stdClass')()); t(32, fn() => mk()->bindTo(null, 'stdClass')());
t(33, fn() => cc(mk()->bindTo($k, 'Closure'))); t(34, fn() => cc(mk()->bindTo(new stdClass))); t(35, fn() => cc(mk()->bindTo($k, 'static'))); t(36, fn() => cc(mk()->bindTo($k)->bindTo(null)));
t(37, fn() => cc(mk()->bindTo($k)->bindTo(new P))); t(38, fn() => mk()->bindTo($k)->bindTo(new P)()); t(39, fn() => mk()->bindTo($k)->bindTo(new P, 'static')()); t(40, fn() => mk()->bindTo($k)->bindTo(new P, P::class)());
t(41, fn() => Closure::bind(fn() => static::sm(), $k)()); t(42, fn() => Closure::bind(fn() => new static, $k)()); t(43, fn() => Closure::bind(fn() => self::sm(), $k)());
t(44, fn() => Closure::bind(function () { yield get_class(); }, $k)()->current()); t(45, fn() => Closure::bind(fn() => array_map(fn($x) => get_class(), [1]), $k)());
t(46, fn() => Closure::bind(fn() => $this->sm(...), $k)()()); t(47, fn() => cc(Closure::bind(fn() => $this->im(...), $k)())); t(48, fn() => cc(Closure::bind(fn() => fn() => 1, $k)()));
t(49, fn() => Closure::bind(fn() => __CLASS__, $k)()); t(50, fn() => (new ReflectionFunction(mk()->bindTo($k)))->getClosureScopeClass()->name);
t(51, fn() => Closure::bind(fn() => property_exists($this, 'pv') . '/' . json_encode(method_exists($this, 'im')) . '/' . json_encode(is_callable([$this, 'im'])), $k)());
t(52, fn() => Closure::bind(fn() => get_object_vars($this), $k)()); t(53, fn() => Closure::bind(fn() => isset($this->pv), $k)());
