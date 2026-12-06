<?php
function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

class P { public $tag='p';
  function im(){ return 'im:'.static::class.':'.get_class($this); }
  static function sm(){ return 'sm:'.static::class; }
  function __call($n,$a){ return "call:$n"; }
  static function __callStatic($n,$a){ return "cs:$n:".static::class; }
  static function s1(){ return self::im(...)(); }
  static function s2(){ return static::im(...)(); }
  static function s3(){ return P::im(...)(); }
  static function s4(){ return self::zz(...)(); }
  static function s5(){ return (fn()=>self::zz())(); }
  static function s6(){ return (function(){ return static::zz(); })(); }
  static function s7(){ return P::im(); }
  static function s8(){ return self::im(); }
  static function s9(){ return static::class.'/'.get_called_class(); }
  static function s10(){ return (static fn()=>static::class)(); }
  static function s11(){ return (fn()=>static::class)(); }
  static function s12(){ return Closure::fromCallable([static::class,'im'])(); }
  static function s13(){ return Closure::fromCallable('P::im')(); }
  static function s14(){ return [static::class,'sm'](...)(); }
  static function s15(){ return (new ReflectionFunction(fn()=>1))->getClosureThis()===null; }
  static function s16(){ return (new ReflectionFunction(function(){}))->isStatic(); }
  static function s17(){ return self::sm(...)(); }
  static function s18(){ return static::sm(...)(); }
  static function s19(){ return (new ReflectionFunction(static::sm(...)))->getClosureCalledClass()->name; }
  static function s20(){ return (new ReflectionFunction(fn()=>1))->getClosureCalledClass()->name; }
  static function s21(){ return is_callable([static::class,'im']) ; }
  static function s22(){ return call_user_func([static::class,'zz']); }
  static function s23(){ return call_user_func('P::zz'); }
  static function s24(){ return array_map(self::sm(...),[1])===array_map('static::sm',[1]) ; }
  static function s25(){ return (function(){ return $this->tag; })(); }
  function via($n,$how){ return match($how){ 0=>$this->$n(), 1=>self::$n(), 2=>static::$n(), 3=>P::$n(), 4=>K::$n(), 5=>call_user_func([$this,$n]), 6=>call_user_func("P::$n"), 7=>$this::$n(), 8=>(fn()=>self::$n())(), 9=>(static fn()=>self::$n())() }; }
}
class K extends P { function viaP($n){ return parent::$n(); } }
foreach([new P,new K] as $o) for($i=1;$i<=25;$i++) for($h=0;$h<10;$h++){ t(get_class($o)."s{$i}h$h", fn()=>$o->via("s$i",$h)); }
for($i=1;$i<=25;$i++){ t("Kpar$i", fn()=>(new K)->viaP("s$i")); t("top$i", fn()=>K::{"s$i"}()); }
