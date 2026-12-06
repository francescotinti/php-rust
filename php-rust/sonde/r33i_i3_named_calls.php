<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

abstract class Base { static $reg = []; public $log = [];
  function __construct($a = 0) { $this->log[] = 'Base:' . static::class . ':' . $a; }
  static function inst() { return static::$reg[static::class] ??= new static; }
  function who() { return static::class . '/' . get_class($this) . '/' . get_called_class(); }
  static function swho() { return static::class . '/' . get_called_class(); }
  function mk() { return new static; }
  function __call($n, $a) { return "call:$n:" . static::class; }
  static function __callStatic($n, $a) { return "cs:$n:" . static::class; }
  protected function prot() { return 'prot:' . static::class; } private function priv() { return 'priv:' . static::class; }
  function callPriv() { return Base::priv(); } function callProt() { return Base::prot(); }
}
class Mid extends Base { function __construct($a = 1) { Base::__construct($a + 10); $this->log[] = 'Mid:' . static::class; }
  function who() { return 'M>' . Base::who(); } function who2() { return 'M>' . parent::who(); } function who3() { return Mid::who(); }
  function sw() { return Base::swho() . '|' . Mid::swho() . '|' . self::swho() . '|' . static::swho() . '|' . parent::swho() . '|' . Leaf::swho(); }
  function up() { return Leaf::who(); } function undefd() { return Base::zzz() . '|' . Mid::zzz() . '|' . Other::zzz(); }
  function mk2() { return get_class(Base::mk()); } function p2() { return Base::prot(); }
  function cuf() { return call_user_func('Base::who') . '|' . call_user_func([Base::class, 'who']) . '|' . call_user_func(['Mid', 'parent::who']) . '|' . call_user_func([$this, 'Base::who']); }
  function gen() { yield Base::who(); yield Base::swho(); }
  function clo() { return (fn() => Base::who())() . '|' . (function () { return Base::who(); })(); }
  function sclo() { return (static fn() => Base::swho())(); }
  function rf() { return (new ReflectionMethod('Base', 'who'))->invoke($this) . '|' . (new ReflectionMethod('Base', 'swho'))->invoke(null); }
}
class Leaf extends Mid { function __construct() { Mid::__construct(5); } function who() { return 'L>' . Mid::who(); } function who4() { return Base::who(); } }
class Sib extends Base { function x() { return Mid::swho(); } function y() { return Mid::who(); } function z() { return Mid::zzz(); } }
class Other { function who() { return 'O:' . static::class; } function x() { return Base::swho() . '|' . Mid::zzz(); } function y() { return Mid::who(); } static function zzz() { return 'Ozzz'; } }
$m = new Mid; $l = new Leaf; $s = new Sib; $o = new Other;
t(1, fn() => $m->log); t(2, fn() => $l->log); t(3, fn() => $m->who()); t(4, fn() => $l->who()); t(5, fn() => $l->who2()); t(6, fn() => $l->who3()); t(7, fn() => $l->who4());
t(8, fn() => $m->sw()); t(9, fn() => $l->sw()); t(10, fn() => $m->up()); t(11, fn() => $l->up()); t(12, fn() => $m->undefd()); t(13, fn() => $l->undefd());
t(14, fn() => $l->mk2()); t(15, fn() => $l->p2()); t(16, fn() => $l->callPriv()); t(17, fn() => $l->callProt()); t(18, fn() => $l->cuf()); t(19, fn() => iterator_to_array($l->gen()));
t(20, fn() => $l->clo()); t(21, fn() => $l->sclo()); t(22, fn() => $l->rf()); t(23, fn() => $s->x()); t(24, fn() => $s->y()); t(25, fn() => $s->z()); t(26, fn() => $o->x()); t(27, fn() => $o->y());
t(28, fn() => get_class(Leaf::inst()) . get_class(Mid::inst()) . count(Base::$reg)); t(29, fn() => Mid::who()); t(30, fn() => Base::swho()); t(31, fn() => Closure::bind(fn() => Base::who(), $l, Sib::class)());
t(32, fn() => Closure::bind(fn() => Base::who(), $l, Leaf::class)()); t(33, fn() => Closure::bind(fn() => Mid::swho(), $l, Other::class)()); t(34, fn() => Closure::bind(fn() => Base::who(), $o, Mid::class)());
t(35, fn() => Closure::bind(fn() => Base::prot(), $l, Mid::class)()); t(36, fn() => Closure::bind(fn() => Base::priv(), $l, Base::class)()); t(37, fn() => Closure::bind(fn() => Base::priv(), $l, Mid::class)());
