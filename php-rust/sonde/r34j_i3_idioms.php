<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { if (!$f instanceof Closure) return json_encode($f); $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class Base { public static $reg = []; public $log = []; function __construct($a = 'b') { $this->log[] = "Base.ctor($a)/" . static::class . '/' . get_called_class(); static::$reg[static::class] = ($this instanceof static); }
  function init() { $this->log[] = 'Base.init/' . static::class; return $this; } static function make() { return new static; } static function who() { return static::class; } function inst() { return static::class . '/' . get_class($this); }
  function tpl() { return static::who() . '|' . self::who() . '|' . Base::who() . '|' . $this->inst(); } }
class Widget extends Base { function __construct() { Base::__construct('w'); Base::init(); } function init() { $this->log[] = 'Widget.init'; return Base::init(); } function inst() { return 'W:' . Base::inst() . ':' . parent::inst(); } static function who() { return 'W' . parent::who() . Base::who(); } }
class Fancy extends Widget { function __construct() { Widget::__construct(); $this->log[] = Base::who() . Widget::who() . Fancy::who() . self::who() . static::who(); } }
class Other { function probe($o) { return [Base::who(), Widget::who(), Fancy::who()]; } function bad() { return Base::inst(); } }
trait Tr { function tcall() { return Base::who() . '/' . Holder::sw() . '/' . self::sw() . '/' . static::sw(); } static function sw() { return static::class; } }
class Holder extends Base { use Tr; function viaTrait() { return $this->tcall(); } function cb() { return array_map('Base::who', [1]) + array_map([Base::class, 'who'], [1]); } function cb2() { return call_user_func('Base::inst'); } function cb3() { return call_user_func([$this, 'Base::inst']); } function cb4() { return call_user_func('parent::inst'); } function gen() { yield Base::inst(); yield Base::who(); } function clo() { return (fn() => Base::inst() . Base::who())(); } function sclo() { return (static fn() => Base::who())(); } }
class HKid extends Holder { }
$i = 0;
t(++$i, fn() => (new Widget)->log);
t(++$i, fn() => (new Fancy)->log);
t(++$i, fn() => (new Fancy)->tpl());
t(++$i, fn() => (new Widget)->tpl());
t(++$i, fn() => (new Base)->tpl());
t(++$i, fn() => Base::$reg);
t(++$i, fn() => (new Other)->probe(new Fancy));
t(++$i, fn() => (new Other)->bad());
t(++$i, fn() => (new HKid)->viaTrait());
t(++$i, fn() => (new Holder)->viaTrait());
t(++$i, fn() => (new HKid)->cb());
t(++$i, fn() => (new HKid)->cb2());
t(++$i, fn() => (new HKid)->cb3());
t(++$i, fn() => (new HKid)->cb4());
t(++$i, fn() => iterator_to_array((new HKid)->gen()));
t(++$i, fn() => (new HKid)->clo());
t(++$i, fn() => (new HKid)->sclo());
t(++$i, fn() => Closure::bind(fn() => Base::inst() . Base::who(), new HKid, Other::class)());
t(++$i, fn() => Closure::bind(fn() => Base::inst() . Base::who(), new HKid)());
t(++$i, fn() => Closure::bind(fn() => Holder::inst(), new Fancy, Holder::class)());
t(++$i, fn() => (new ReflectionMethod('Base', 'inst'))->invoke(new HKid));
t(++$i, fn() => (new ReflectionMethod('Base', 'who'))->invoke(new HKid));
t(++$i, fn() => (new ReflectionMethod('Base', 'who'))->invoke(null));
t(++$i, fn() => HKid::make()->inst());
t(++$i, fn() => Fancy::make()->inst());
t(++$i, fn() => Base::inst());
t(++$i, fn() => [Base::who(), Widget::who(), Fancy::who(), HKid::who()]);
abstract class Model { protected static $booted = []; public $attrs = []; static function boot() { static::$booted[static::class] = true; return array_keys(static::$booted); } function __construct() { if (!isset(static::$booted[static::class])) static::boot(); Model::fire('ctor'); } static function fire($e) { return static::class . ":$e"; } function save() { return Model::fire('save') . '|' . static::fire('save') . '|' . self::fire('s') . '|' . $this->touch(); } function touch() { return Model::class === self::class ? Model::fire('touch') : 'x'; } static function __callStatic($n, $a) { return 'cs:' . static::class . ":$n"; } function __call($n, $a) { return 'c:' . static::class . ":$n"; } function magic() { return Model::nope() . '|' . static::nope() . '|' . self::nope() . '|' . User::nope() . '|' . Post::nope(); } }
class User extends Model { } class Post extends Model { function save() { return 'Post:' . Model::save() . '|' . parent::save(); } }
t(++$i, fn() => (new User)->save());
t(++$i, fn() => (new Post)->save());
t(++$i, fn() => User::boot());
t(++$i, fn() => (new User)->magic());
t(++$i, fn() => (new Post)->magic());
t(++$i, fn() => User::nope());
t(++$i, fn() => Model::fire('x'));
