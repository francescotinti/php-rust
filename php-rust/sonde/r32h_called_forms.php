<?php
function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

trait T { function tm(){ return 'tm:'.static::class.':'.self::class.':'.get_class($this); } static function tsm(){ return 'tsm:'.static::class; }
  function tcall(){ return P::tm().'|'.self::tm().'|'.P::tsm(); } }
abstract class A0 { abstract function ab(); function viaAb(){ return A0::conc().'|'.static::class; } function conc(){ return 'conc:'.static::class.':'.get_class($this); }
  static $reg=[]; function regme(){ static::$reg[static::class]=(static::$reg[static::class]??0)+1; return static::class; } function __construct(public $c='d'){ $this->made=static::class; } public $made; }
class P extends A0 { use T; static $cnt='Pc';
  function ab(){ return 'ab:'.static::class; }
  function who(){ return static::class.'/'.get_called_class().'/'.get_class($this).'/'.get_class(new static); }
  function gen(){ yield static::class; yield get_class($this); }
  function stat(){ static $n=0; return ++$n.static::class; }
  function sp(){ return static::$cnt; }
  function clo(){ return function(){ return static::class.'/'.get_class($this); }; }
  function arr(){ return fn()=>static::class; }
  function fcc(){ return $this->who(...); }
  function __call($n,$a){ return "call:$n:".static::class.':'.get_class($this); }
  static function __callStatic($n,$a){ return "cs:$n:".static::class; }
  private function pv(){ return 'pv:'.static::class; }
  protected function pt(){ return 'pt:'.static::class; }
  function named($a=1,$b=2){ return "$a$b".static::class; }
  function &refret(){ static $x; $x=static::class; return $x; }
}
class K extends P { static $cnt='Kc';
  function __construct(){ P::__construct('k1'); }
  function c1(){ return P::who(); }
  function c2(){ $c='P'; return $c::who(); }
  function c3(){ return $this::who(); }
  function c4(){ $o=new P; return $o::who(); }
  function c5(){ return [P::class,'who'](); }
  function c6(){ return 'P::who'(); }
  function c7(){ $f=P::who(...); return $f(); }
  function c8(){ return iterator_to_array(P::gen()); }
  function c9(){ return P::stat().P::stat().$this->stat(); }
  function c10(){ return P::sp().'|'.A0::conc().'|'.A0::viaAb(); }
  function c11(){ return P::clo()(); }
  function c12(){ return P::arr()(); }
  function c13(){ return P::fcc()(); }
  function c14(){ return P::nope(1); }
  function c15(){ return P::pv(); }
  function c16(){ return P::pt(); }
  function c17(){ return P::named(b: 5); }
  function c18(){ return P::named(...['b'=>7]); }
  function c19(){ return P::named(...[8,9]); }
  function c20(){ return P::refret(); }
  function c21(){ return P::tm().'|'.P::tsm().'|'.P::tcall(); }
  function c22(){ return P::ab().'|'.A0::regme().'|'.P::regme().'|'.json_encode(A0::$reg); }
  function c23(){ return $this->made.'|'.$this->c; }
  function c24(){ return (new ReflectionMethod('P','who'))->invoke($this); }
  function c25(){ return call_user_func_array('P::who',[]); }
  function c26(){ return call_user_func_array([P::class,'who'],[]); }
  function c27(){ return array_map('P::who',[1])[0] ?? null; }
  function c28(){ return K::who().'|'.L::class; }
  function c29(){ try { return L::who(); } catch(Error $e){ return 'E:'.$e->getMessage(); } }
  function c30(){ return \P::who().'|'.p::WHO(); }
  function c31(){ return (function(){ return P::who(); })(); }
  function c32(){ return (fn()=>P::who())(); }
  function c33(){ return (function(){ return P::who(); })->call(new L); }
  function c34(){ return Closure::bind(function(){ return P::who(); }, new L, P::class)(); }
  function c35(){ return Closure::bind(function(){ return P::who(); }, new P, K::class)(); }
  function c36(){ return A0::who(); }
  function c37(){ return P::who(...)->call(new L); }
  function c38(){ $m='who'; return P::$m(); }
  function c39(){ $m='who'; $c='P'; return $c::$m(); }
  function c40(){ return parent::who().'|'.self::who().'|'.static::who(); }
}
class L extends K { function who(){ return 'L>'.P::who().'>'.K::who().'>'.parent::who(); } }
foreach([new K,new L] as $o) for($i=1;$i<=40;$i++){ $m="c$i"; t(get_class($o).$i, fn()=>$o->$m()); }
