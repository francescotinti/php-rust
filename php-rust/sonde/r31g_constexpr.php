<?php
function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

class C {
  const F = self::sm(...);
  const G = C::sm(...);
  const P = self::priv(...);
  const I = self::im(...);
  public static $sp = self::priv(...);
  public $ip = self::priv(...);
  public $ip2 = C::sm(...);
  static function sm($x=1){return "sm$x";}
  private static function priv($x=1){return "priv$x";}
  function im(){return 'im';}
  function useI(){ return (self::I)(); }
  function useP(){ return (self::P)(); }
  static function def($cb = self::priv(...)){ return $cb(7); }
  function idef($cb = self::priv(...)){ return $cb(8); }
}
t(1, fn()=>(C::F)(2));
t(2, fn()=>(C::G)(3));
t(3, fn()=>(C::P)(4));
t(4, fn()=>(C::I)());
t(5, fn()=>(new C)->useI());
t(6, fn()=>(new C)->useP());
t(7, fn()=>(C::$sp)(5));
t(8, fn()=>((new C)->ip)(6));
t(9, fn()=>((new C)->ip2)(6));
t(10, fn()=>C::def());
t(11, fn()=>(new C)->idef());
class D2 extends C { const H = parent::F; }
t(12, fn()=>(D2::H)(9));
t(13, fn()=>(D2::F)(9));
t(14, fn()=>(D2::P)(9));
function gf($cb = C::sm(...)){ return $cb('g'); }
t(15, fn()=>gf());
const TOP = C::sm(...);
t(16, fn()=>(TOP)('t'));
const TOP2 = strlen(...);
t(17, fn()=>(TOP2)('abc'));
class E3 { const K = [self::a(...), 'x'=>self::b(...)]; static function a(){return 'a';} private static function b(){return 'b';} static function run(){ return (self::K['x'])(); } }
t(18, fn()=>(E3::K[0])());
t(19, fn()=>(E3::K['x'])());
t(20, fn()=>E3::run());
