<?php
function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

class Coll { private array $it=[3,1,2]; 
  private function dbl($x){return $x*2;} protected static function cmp($a,$b){return $a<=>$b;} static function fac($x=0){ return new static; } private static function pcmp($a,$b){return $b<=>$a;}
  function a(){ return array_map($this->dbl(...), $this->it); }
  function b(){ $a=$this->it; usort($a, static::cmp(...)); return $a; }
  function c(){ $a=$this->it; usort($a, self::pcmp(...)); return $a; }
  function d(){ return array_filter($this->it, self::odd(...)); }
  private function odd($x){ return $x&1; }
  static function e(){ $a=[3,1,2]; usort($a, static::cmp(...)); return $a; }
  static function f(){ $a=[3,1,2]; usort($a, [static::class,'pcmp']); return $a; }
  static function g(){ return get_class(Cont::call(self::fac(...))); }
  static function h(){ return get_class(Cont::call(static::fac(...))); }
  function i(){ return array_map(self::dbl(...), $this->it); }
  function j(){ return array_map(static::dbl(...), $this->it); }
  function k(){ return iterator_to_array(new CallbackFilterIterator(new ArrayIterator($this->it), $this->odd(...)), false); }
  function l(){ $a=$this->it; array_walk($a, $this->w(...)); return $a; } private function w(&$v,$k){ $v=$v+$k; }
  function m(){ return array_reduce($this->it, static::sum(...), 0); } protected static function sum($c,$x){return $c+$x;}
  function n(){ return call_user_func(static::sum(...), 1, 2); }
  function o(){ return call_user_func_array(self::dbl(...), ['x'=>4]); }
  function p(){ return call_user_func_array($this->dbl(...), [5]); }
  function q(){ return preg_replace_callback('/\d/', self::rc(...), 'a1b2'); } private function rc($m){ return $m[0]*2; }
  function r(){ return preg_replace_callback('/\d/', static::src(...), 'a1b2'); } private static function src($m){ return $m[0]*3; }
  function s(){ $f = static::cmp(...); return $f(1,2); }
  function u(){ return is_callable(self::dbl(...)); }
}
class Sub extends Coll { protected static function cmp($a,$b){return $b<=>$a;} }
class Cont { static function call(callable $c, ...$a){ return $c(...$a); } static function cs(string $s){ return $s(...)(); } static function ca(array $a){ return $a(...)(); } }
foreach(range('a','s') as $m){ if($m==='e'||$m==='f'||$m==='g'||$m==='h'){ t("Coll::$m", fn()=>Coll::$m()); t("Sub::$m", fn()=>Sub::$m()); } t("Coll.$m", fn()=>(new Coll)->$m()); t("Sub.$m", fn()=>(new Sub)->$m()); }
t('u', fn()=>(new Coll)->u());
t('cfg1', fn()=>get_class(Cont::cs('Coll::fac')));
t('cfg2', fn()=>get_class(Cont::ca(['Sub','fac'])));
t('cfg3', fn()=>Cont::cs('Coll::cmp'));
t('cfg4', fn()=>Cont::ca(['Coll','dbl']));
t('cfg5', fn()=>Cont::cs('Coll::dbl'));
t('cfg6', fn()=>Cont::ca([new Coll,'dbl']));
t('cfg7', fn()=>Cont::cs('strtoupper'));
t('cfg8', fn()=>Cont::ca([new Coll,'a']));
t('cfg9', fn()=>Cont::cs('Coll::a'));
