<?php
function t($l,$f){ echo "#$l "; try{ echo json_encode($f()),"\n"; }catch(\Throwable $e){ echo get_class($e),': ',$e->getMessage(),"\n"; } }

class P { public static $reg=[]; public $tag='P';
  function im(){ return [static::class, get_called_class(), get_class($this)]; }
  static function sm(){ return [static::class, get_called_class()]; }
  function viaName(){ return [P::im(), P::sm(), self::im(), static::sm()]; }
  function __construct(){ static::$reg[] = static::class; }
  static function make(){ return new static; }
  function fac(){ return get_class(P::make()); }
  function gen(){ yield P::im(); yield self::sm(); }
  function cl(){ return (fn()=> P::im())(); }
  function scl(){ return (static fn()=> P::sm())(); }
  function cuf(){ return [call_user_func('P::im'), call_user_func([P::class,'im']), call_user_func('P::sm'), call_user_func([$this,'im'])]; }
}
class C1 extends P { public $tag='C1'; function __construct(){ P::__construct(); }
  function up(){ return [P::im(), parent::im(), C1::im(), P::sm(), parent::sm()]; }
  static function sup(){ return [P::sm(), parent::sm(), static::sm()]; } }
class C2 extends C1 { function __construct(){ C1::__construct(); } function side(){ return [C1::im(), P::im(), C2::im()]; } }
class Sib extends P { function other(){ return [@C1::sm()]; } function self2(){ return Sib::im(); } }
class U { function viaU(){ try { return P::sm(); } catch (Error $e) { return $e->getMessage(); } } function inst(){ try { return P::im(); } catch (Error $e) { return $e->getMessage(); } } }
class Old { public $w; function Old2(){ $this->w = 'base'; return static::class; } }
class Widget extends Old { function __construct(){ $this->r = @Old::Old2(); } public $r; }
class MyWidget extends Widget { function __construct(){ Widget::__construct(); } }
class Sing { protected static $inst=[]; static function get(){ return static::$inst[static::class] ??= new static; } function who(){ return [Sing::get() === $this, static::get() === $this, self::get() === $this, get_class(Sing::get())]; } }
class Sing2 extends Sing {}
class MC { function __call($m,$a){ return "call:$m:".static::class; } static function __callStatic($m,$a){ return "static:$m:".static::class; } function t1(){ return [MC::zz(), self::zz(), static::zz(), $this->zz()]; } static function t2(){ return [MC::zz(), self::zz(), static::zz()]; } }
class MC2 extends MC { function t3(){ return [MC::zz(), parent::zz(), MC2::zz()]; } }
trait TR { function tm(){ return [self::class, static::class, self::ts(), static::ts(), TRU::ts()]; } static function ts(){ return static::class; } }
class TRU { use TR; } class TRU2 extends TRU {}
P::$reg=[];
t(1, fn()=> (new P)->viaName());
t(2, fn()=> (new C1)->viaName());
t(3, fn()=> (new C2)->viaName());
t(4, fn()=> (new C1)->up());
t(5, fn()=> (new C2)->up());
t(6, fn()=> [C1::sup(), C2::sup()]);
t(7, fn()=> (new C2)->side());
t(8, fn()=> (new Sib)->other());
t(9, fn()=> (new Sib)->self2());
t(10, fn()=> [(new U)->viaU(), (new U)->inst()]);
t(11, fn()=> [(new C1)->fac(), (new C2)->fac(), (new P)->fac()]);
t(12, fn()=> P::$reg);
t(13, fn()=> iterator_to_array((new C2)->gen()));
t(14, fn()=> [(new C1)->cl(), (new C2)->scl()]);
t(15, fn()=> (new C1)->cuf());
t(16, fn()=> [(new MyWidget)->r, (new Widget)->r, (new MyWidget)->w]);
t(17, fn()=> [Sing::get()->who(), Sing2::get()->who()]);
t(18, fn()=> [(new MC)->t1(), (new MC2)->t1()]);
t(19, fn()=> [MC::t2(), MC2::t2()]);
t(20, fn()=> (new MC2)->t3());
t(21, fn()=> [(new TRU)->tm(), (new TRU2)->tm()]);
t(22, fn()=> (function(){ return [P::im(), P::sm()]; })->call(new C2));
t(23, fn()=> Closure::bind(function(){ return [P::im(), C1::im()]; }, new C2, P::class)());
t(24, fn()=> Closure::bind(function(){ return [P::sm(), C1::sm()]; }, null, C2::class)());
t(25, fn()=> (new ReflectionMethod('P','im'))->invoke(new C2));
t(26, fn()=> (new ReflectionMethod('P','viaName'))->invoke(new C1));
t(27, fn()=> array_map(fn($o)=> $o->viaName()[0][0], [new P, new C1, new C2]));
t(28, function(){ $o = new C2; $m = 'im'; $c = 'P'; return [$c::$m(), $o::sm(), $o::im()]; });
t(29, function(){ $o = new C1; return (fn()=> [$this::sm(), $this::im(), static::sm()])->call($o); });
t(30, function(){ return (new class extends C1 { function z(){ return [P::im()[0] === static::class, C1::sm()[0], parent::im()[0] === static::class]; } })->z(); });
