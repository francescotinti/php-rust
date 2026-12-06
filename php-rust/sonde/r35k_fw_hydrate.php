<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { if (!$f instanceof Closure) return json_encode($f); $r = new ReflectionFunction($f); return $r->getName() . '|' . ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class Ent { private $id = 1; protected $name = 'n'; public $pub = 'p'; private static $count = 5; private const SECRET = 'sec'; private function hid($x = 'd') { return "hid$x" . static::class; } private static function shid() { return 'shid' . static::class; } private readonly int $ro; function __construct() { $this->ro = 3; } }
class SubEnt extends Ent { private $id = 2; private $extra = 'e'; private function hid($x = 'd') { return "subhid$x"; } }
abstract class AbsEnt { private $a = 'abs'; } class ConcEnt extends AbsEnt { private $c = 'conc'; }
interface HasX { const X = 'ix'; } trait TX { private $tx = 'tx'; private function th() { return 'th' . self::class; } } class WithT implements HasX { use TX; }
final class Hydrator { static function get($o, $p, $scope = null) { return Closure::bind(function () use ($p) { return $this->$p; }, $o, $scope ?? get_class($o))(); }
  static function set($o, $p, $v, $scope = null) { Closure::bind(function () use ($p, $v) { $this->$p = $v; }, $o, $scope ?? $o)(); return $o; }
  static function all($o, $scope) { return (function () { return get_object_vars($this); })->bindTo($o, $scope)(); }
  static function hydrate($class, array $data) { $r = new ReflectionClass($class); $o = $r->newInstanceWithoutConstructor(); (function () use ($data) { foreach ($data as $k => $v) $this->$k = $v; })->call($o); return $o; } }
$i = 0;
foreach (['Ent' => fn() => new Ent, 'SubEnt' => fn() => new SubEnt] as $on => $mk) foreach (['Ent', 'SubEnt', null, 'static', 'stdClass', 'Closure', 'HasX', 'TX', 'AbsEnt', 'Nope', 'ent', '\\Ent'] as $sc) {
  $sl = json_encode($sc);
  foreach (['id', 'name', 'pub', 'extra', 'ro'] as $p) t(++$i . "[get $on.$p scope $sl]", fn() => $sc === null ? Hydrator::get($mk(), $p) : Hydrator::get($mk(), $p, $sc));
  t(++$i . "[set $on.id scope $sl]", function () use ($mk, $sc) { $o = $mk(); Hydrator::set($o, 'id', 99, $sc); return [Hydrator::get($o, 'id', 'Ent'), $o instanceof SubEnt ? Hydrator::get($o, 'id', 'SubEnt') : null]; });
  t(++$i . "[all $on scope $sl]", fn() => Hydrator::all($mk(), $sc ?? 'static'));
  t(++$i . "[static/const $on scope $sl]", fn() => Closure::bind(fn() => [self::$count, static::$count ?? null, self::SECRET, static::class, self::class], $mk(), $sc ?? 'static')());
  t(++$i . "[hid $on scope $sl]", fn() => Closure::bind(fn() => [$this->hid('q'), self::shid(), static::shid()], $mk(), $sc ?? 'static')());
  t(++$i . "[nullthis static $on scope $sl]", fn() => Closure::bind(static fn() => [self::$count, self::shid()], null, $sc ?? 'static')());
  t(++$i . "[call() $on scope $sl]", fn() => (function () { return [$this->id, $this->hid(), static::class, self::class, get_class()]; })->call($mk()));
}
t(++$i . '[hydrate]', function () { $o = Hydrator::hydrate('SubEnt', ['id' => 7, 'extra' => 'E', 'name' => 'N', 'dyn' => 1]); return [Hydrator::get($o, 'id', 'Ent'), Hydrator::get($o, 'id'), Hydrator::all($o, 'SubEnt')]; });
t(++$i . '[hydrate ro]', function () { $o = Hydrator::hydrate('Ent', ['ro' => 9]); try { Hydrator::set($o, 'ro', 10, 'Ent'); } catch (Error $e) { return [get_class($e), $e->getMessage(), Hydrator::get($o, 'ro')]; } });
t(++$i . '[abs parent private]', fn() => [Hydrator::get(new ConcEnt, 'a', 'AbsEnt'), Hydrator::get(new ConcEnt, 'c'), Hydrator::all(new ConcEnt, 'AbsEnt')]);
t(++$i . '[abs child scope cannot see a]', fn() => Hydrator::get(new ConcEnt, 'a'));
t(++$i . '[trait priv]', fn() => [Hydrator::get(new WithT, 'tx'), Closure::bind(fn() => $this->th() . self::X, new WithT, WithT::class)()]);
t(++$i . '[trait as scope]', fn() => Closure::bind(fn() => $this->tx, new WithT, 'TX')());
t(++$i . '[iface as scope]', fn() => Closure::bind(fn() => [self::X, self::class, static::class], new WithT, 'HasX')());
t(++$i . '[symfony VarExporter-like]', function () { $h = Closure::bind(static function ($o, $v) { foreach ($v as $k => $x) $o->$k = $x; return $o; }, null, Ent::class); $o = $h(new SubEnt, ['id' => 5, 'name' => 'z']); return Hydrator::all($o, 'Ent'); });
t(++$i . '[doctrine instantiator]', function () { $o = unserialize('O:6:"SubEnt":0:{}'); return [get_class($o), Hydrator::get($o, 'id')]; });
t(++$i . '[lazy ghost unset+__get]', function () { $c = new class { public $a = 1; private $b = 2; private $init = false; function __get($n) { $this->init = true; $this->$n = "lazy$n"; return $this->$n; } }; (function () { unset($this->a, $this->b); })->call($c); return [$c->a, Closure::bind(fn() => [$this->b, $this->init], $c, get_class($c))()]; });
t(++$i . '[prophecy-like]', function () { $f = function ($m) { return [$this->$m(), method_exists($this, $m), is_callable([$this, $m])]; }; return [$f->call(new Ent, 'hid'), Closure::bind($f, new SubEnt, Ent::class)('hid'), Closure::bind($f, new SubEnt, SubEnt::class)('hid')]; });
t(++$i . '[bind to enum case]', function () { return Closure::bind(fn() => [$this->name, self::class, static::class, self::B->value], Su::A, Su::class)(); });
enum Su: string { case A = 'a'; case B = 'b'; private const P = 1; }
t(++$i . '[bind anon]', function () { $o = new class { private $z = 'zz'; }; return Closure::bind(fn() => $this->z, $o, $o)() . (function () { return $this->z; })->call($o) . Closure::bind(fn() => $this->z, $o, get_class($o))(); });
t(++$i . '[rebind chain]', function () { $f = fn() => $this->id ?? 'none'; $a = Closure::bind($f, new Ent, Ent::class); $b = $a->bindTo(new SubEnt); $c = $b->bindTo(new SubEnt, SubEnt::class); $d = $c->bindTo(new Ent, 'static'); return [$a(), $b(), $c(), cc($d)]; });
