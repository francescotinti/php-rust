<?php
function t($l, $f) { echo "#$l "; try { $r = $f(); echo is_object($r) && !($r instanceof JsonSerializable) ? get_class($r) : json_encode($r), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), ' @', $e->getLine(), "\n"; } }
set_error_handler(function($n,$s,$f,$l){ echo "[E$n:$s]"; return true; });

class W { static $inst = []; public $tag; function __construct($t = 'w') { $this->tag = $t; } function who() { return static::class; } static function swho() { return static::class; } static function make() { return new static('m'); }
  static function inst() { return static::$inst[static::class] ??= new static(static::class); } function viaName() { return W::who(); } function viaNameS() { return W::swho(); } function viaSelf() { return self::swho(); }
  function gc() { return get_class(); } function gcc() { return get_called_class(); } function gp() { return get_parent_class(); } function cl() { return (function () { return [get_class(), static::class]; })(); }
  function scl() { return (static fn() => [get_class(), static::class])(); } function __call($n, $a) { return "W__call:$n"; } static function __callStatic($n, $a) { return "W__cs:$n:" . static::class; } }
class W2 extends W { function __construct($t = 'w2') { W::__construct($t . '!'); } function up() { return W::who(); } function ups() { return W::swho(); } function par() { return parent::who(); } function miss() { return W::nomethod(); } function gp() { return get_parent_class(); } }
class W3 extends W2 { function up3() { return W2::up(); } static function reg() { return [W::inst()->tag, W2::inst()->tag, static::inst()->tag]; } }
class Other { function o() { return W::swho(); } function o2() { return W::nomethod(); } function o3() { return (new W2)->up(); } }
trait TG { function tg() { return [get_class(), self::class, static::class]; } } class UG { use TG; } class UG2 extends UG {}
function plain() { return get_class(); }

t(1, fn() => (new W2)->up());
t(2, fn() => (new W2)->ups());
t(3, fn() => (new W2)->par());
t(4, fn() => (new W3)->up3());
t(5, fn() => (new W2)->viaName());
t(6, fn() => (new W2)->viaNameS());
t(7, fn() => (new W3)->viaSelf());
t(8, fn() => (new W2)->tag);
t(9, fn() => (new W3)->tag);
t(10, fn() => get_class(W2::make()));
t(11, fn() => W3::reg());
t(12, fn() => (new W2)->miss());
t(13, fn() => (new Other)->o());
t(14, fn() => (new Other)->o2());
t(15, fn() => (new Other)->o3());
t(16, fn() => (new W2)->gc());
t(17, fn() => (new W2)->gcc());
t(18, fn() => (new W2)->gp());
t(19, fn() => (new W)->gp());
t(20, fn() => (new W2)->cl());
t(21, fn() => (new W2)->scl());
t(22, fn() => (new UG2)->tg());
t(23, fn() => plain());
t(24, fn() => (function () { return get_class(); })());
t(25, fn() => Closure::bind(function () { return get_class(); }, new W2, W::class)());
t(26, fn() => Closure::bind(function () { return [get_class(), static::class]; }, null, W2::class)());
t(27, fn() => call_user_func('W2::swho'));
t(28, fn() => call_user_func([new W3, 'who']));
t(29, fn() => call_user_func(['W3', 'swho']));
t(30, fn() => call_user_func_array('get_class', [new W3]));
t(31, fn() => get_class(null));
t(32, fn() => W::undefinedStatic());
t(33, fn() => W2::undefinedStatic());
t(34, fn() => (new W3)->undefinedInst());
t(35, fn() => array_map('get_class', [new W, new W2]));
t(36, fn() => (new ReflectionMethod('W', 'who'))->invoke(new W3));
t(37, fn() => (new ReflectionMethod('W', 'swho'))->invoke(null));
t(38, fn() => (new ReflectionFunction(Closure::bind(fn() => 1, new W2, W::class)))->getClosureCalledClass()->name);
t(39, fn() => (new ReflectionFunction((new W2)->who(...)))->getClosureCalledClass()->name);
t(40, fn() => (new ReflectionFunction(W2::swho(...)))->getClosureScopeClass()->name);
