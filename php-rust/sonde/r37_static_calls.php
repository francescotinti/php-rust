<?php
$GLOBALS['n']=0;
function t($f){ $n=++$GLOBALS['n']; echo "#$n "; try{ echo json_encode($f()),"\n"; }catch(\Throwable $e){ echo get_class($e),': ',$e->getMessage(),"\n"; } }
class Base { static $inst = []; static function get(){ return static::$inst[static::class] ??= new static; } function who(){ return static::class; } static function swho(){ return static::class; } function __construct(){ } function init($x){ return static::class . ":init$x"; } function viaName(){ return Base::who(); } function viaSelf(){ return self::who(); } function viaStat(){ return Base::swho(); } function gc(){ return @get_class(); } function gcc(){ return get_called_class(); } }
class Widget extends Base { function __construct($x = 0){ Base::__construct(); $this->x = Base::init($x); } public $x; function up(){ return [parent::who(), Base::who(), self::who(), static::who(), Base::swho(), parent::swho()]; } }
class Other { function call(){ return [Base::swho(), Widget::swho()]; } function bad(){ return Base::who(); } }
trait Sing { static function i(){ static $o; return $o ??= new static; } function nm(){ return self::class . '|' . static::class . '|' . @get_class(); } }
class U1 { use Sing; } class U2 extends U1 {}
class Mg { function __call($n, $a){ return "call:$n"; } static function __callStatic($n, $a){ return "static:$n"; } function go(){ return [Mg::zz(), self::zz(), static::zz(), $this->zz()]; } static function sgo(){ return [Mg::zz(), self::zz(), static::zz()]; } }
class Mg2 extends Mg { function go2(){ return [Mg::yy(), parent::yy(), Mg2::yy()]; } }
t(fn() => get_class(Widget::get()) . get_class(Base::get()) . count(Base::$inst));
t(fn() => (new Widget(3))->x);
t(fn() => (new Widget)->up());
t(fn() => (new Widget)->viaName());
t(fn() => (new Widget)->viaSelf());
t(fn() => (new Widget)->viaStat());
t(fn() => (new Other)->call());
t(fn() => (new Other)->bad());
t(fn() => [(new Widget)->gc(), (new Widget)->gcc(), (new Base)->gcc()]);
t(fn() => [get_class(U1::i()), get_class(U2::i()), (new U2)->nm(), (new U1)->nm()]);
t(fn() => (new Mg)->go());
t(fn() => Mg::sgo());
t(fn() => (new Mg2)->go());
t(fn() => (new Mg2)->go2());
t(fn() => Mg2::sgo());
t(fn() => call_user_func('Base::swho'));
t(fn() => call_user_func(['Widget', 'swho']));
t(fn() => call_user_func([new Widget, 'who']));
t(fn() => (function () { return [Base::who(), Base::swho()]; })->call(new Widget));
t(fn() => Closure::bind(function () { return Base::who(); }, new Widget, Other::class)());
t(function () { $g = (function () { yield Base::who(); yield static::class; })->call(new Widget); return iterator_to_array($g); });
t(fn() => (new ReflectionMethod('Base', 'who'))->invoke(new Widget));
t(fn() => (new ReflectionMethod('Base', 'swho'))->invoke(null));
t(fn() => array_map([new Widget, 'who'], [1]));
t(fn() => array_map('Widget::swho', [1]));
t(function () { $w = new Widget; return $w::swho() . $w::class; });
t(function () { $c = 'Widget'; return [$c::swho(), (new $c)->who()]; });
t(fn() => get_class());
t(fn() => get_parent_class(new Widget));
t(fn() => (function () { return get_parent_class(); })->call(new Widget));
t(fn() => get_class(null));
t(fn() => array_map('get_class', [new Widget, new Other]));
t(fn() => call_user_func_array('get_class', []));
t(function () { $f = get_class(...); return $f(new Other); });
t(fn() => (new class extends Base {})->who() === (new class extends Base {})->who());
t(fn() => (static fn() => @get_class())->bindTo(null, Widget::class)());
