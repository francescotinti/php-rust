<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { if (!$f instanceof Closure) return json_encode($f); $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class Par { private $pp = 'pp'; private static $ps = 'ps'; private const PC = 'pc'; private function pm() { return 'pm'; } protected $prot = 'prot'; }
class Ent extends Par { private $id = 7; private $name = 'n'; private static $cnt = 3; private const EC = 'ec'; private function hid($a = 1) { return "hid$a"; } public readonly int $ro; function __construct() { $this->ro = 1; } }
class MyAO extends ArrayObject { private $mine = 'mine'; function mk() { return fn() => $this->mine . get_class(); } function smk() { return static fn() => get_class() . static::class; } }
class MyEx extends RuntimeException { private $sec = 'sec'; function mk() { return function () { return $this->sec . $this->message . self::class; }; } }
$e = new Ent;
t(1, fn() => Closure::bind(fn() => $this->id, $e, $e::class)());
t(2, fn() => (fn() => $this->name)->call($e));
t(3, fn() => Closure::bind(fn() => $this->id, $e, get_class($e))());
t(4, fn() => Closure::bind(function () { return get_object_vars($this); }, $e, Ent::class)());
t(5, fn() => Closure::bind(function () { return get_object_vars($this); }, $e, Par::class)());
t(6, fn() => Closure::bind(fn() => $this->pp, $e, Par::class)());
t(7, fn() => Closure::bind(fn() => $this->pp, $e, Ent::class)());
t(8, fn() => Closure::bind(fn() => static::$cnt, null, Ent::class)());
t(9, fn() => Closure::bind(fn() => self::$ps, null, Par::class)());
t(10, fn() => Closure::bind(fn() => self::PC, null, Par::class)());
t(11, fn() => Closure::bind(fn() => static::EC, null, Ent::class)());
t(12, fn() => Closure::bind(fn() => Ent::EC, null, Par::class)());
t(13, fn() => Closure::bind(fn() => $this->hid(5), $e, Ent::class)());
t(14, fn() => Closure::bind(fn() => $this->pm(), $e, Ent::class)());
t(15, fn() => Closure::bind(fn() => $this->pm(), $e, Par::class)());
t(16, fn() => Closure::bind(function ($v) { $this->id = $v; return $this->id; }, $e, Ent::class)(9));
t(17, fn() => Closure::bind(function () { $this->ro = 5; return $this->ro; }, $e, Ent::class)());
t(18, fn() => Closure::bind(fn() => new self, null, Ent::class)()->ro);
t(19, fn() => Closure::bind(fn() => new static, null, Ent::class)()->ro);
t(20, fn() => Closure::bind(fn() => (new ReflectionClass(static::class))->newInstanceWithoutConstructor() instanceof Ent, null, Ent::class)());
t(21, fn() => Closure::bind(static fn($o) => $o->id, null, Ent::class)($e));
t(22, fn() => Closure::bind(static function ($o, $k, $v) { $o->$k = $v; return $o->$k; }, null, Ent::class)($e, 'name', 'zz'));
t(23, fn() => Closure::bind(fn() => $this->id, $e)());
t(24, fn() => (fn() => $this->id)->bindTo($e)());
t(25, fn() => (fn() => get_class())->bindTo($e)());
t(26, fn() => (fn() => $this->prot)->bindTo($e)());
t(27, fn() => (fn() => $this->ro)->bindTo($e)());
$m = new MyAO([1, 2, 3]);
t(28, fn() => Closure::bind(fn() => $this->mine, $m, MyAO::class)());
t(29, fn() => Closure::bind(fn() => $this->mine, $m, ArrayObject::class));
t(30, fn() => Closure::bind(fn() => count($this), $m, 'ArrayObject'));
t(31, fn() => (fn() => $this->mine)->call($m));
t(32, fn() => (fn() => count($this))->call(new ArrayObject([1, 2])));
t(33, fn() => $m->mk()());
t(34, fn() => $m->smk()());
t(35, fn() => cc($m->mk()->bindTo(new MyAO)));
t(36, fn() => cc($m->mk()->bindTo(new ArrayObject)));
t(37, fn() => cc($m->mk()->bindTo(null)));
t(38, fn() => cc($m->mk()->bindTo(new ArrayObject, ArrayObject::class)));
t(39, fn() => cc($m->smk()->bindTo(null, ArrayObject::class)));
$x = new MyEx('msg');
t(40, fn() => $x->mk()());
t(41, fn() => Closure::bind(fn() => $this->message, $x, MyEx::class)());
t(42, fn() => Closure::bind(fn() => $this->message, $x, Exception::class));
t(43, fn() => Closure::bind(fn() => $this->sec, $x, RuntimeException::class));
t(44, fn() => (fn() => $this->sec)->call($x));
t(45, fn() => (fn() => $this->message)->call(new Exception('plain')));
t(46, fn() => Closure::bind(function () { $this->message = 'chg'; return $this->getMessage(); }, $x, MyEx::class)());
t(47, fn() => Closure::bind(function () { return $this->trace ?? 'notrace'; }, $x, Exception::class));
t(48, fn() => (function () { return static::class . get_class(); })->bindTo($x, 'static')());
t(49, fn() => array_map(Closure::bind(fn($k) => $this->$k, $e, Ent::class), ['id', 'name']));
t(50, function () use ($e) { $a = [3, 1, 2]; usort($a, Closure::bind(fn($x, $y) => ($x <=> $y) * $this->id, $e, Ent::class)); return $a; });
t(51, fn() => Closure::bind(fn() => array_map(fn($k) => $this->$k . get_class(), ['id']), $e, Ent::class)());
t(52, fn() => Closure::bind(fn() => array_map(fn($k) => get_class() . static::class, [1]), $e)());
t(53, fn() => Closure::bind(function () { $a = [2, 1]; usort($a, fn($x, $y) => $x <=> $y); return [$a, get_class()]; }, $e)());
t(54, fn() => Closure::bind(function () { return (function () { return (fn() => get_class() . '/' . static::class)(); })(); }, $e)());
t(55, fn() => Closure::bind(function () { return (static function () { return (static fn() => get_class() . '/' . static::class)(); })(); }, $e)());
t(56, fn() => Closure::bind(function () { return cc(function () {}) . ' ' . cc(static fn() => 1); }, $e)());
t(57, fn() => Closure::bind(function () { return cc(function () {}) . ' ' . cc(static fn() => 1); }, null, Ent::class)());
t(58, fn() => Closure::bind(function () { return cc((function () {})->bindTo(null)) ; }, $e)());
t(59, fn() => Closure::bind(function () { return cc((function () {})->bindTo(new Par)) ; }, $e)());
t(60, fn() => Closure::bind(function () { return cc((function () {})->bindTo($this, Par::class)) ; }, $e)());
