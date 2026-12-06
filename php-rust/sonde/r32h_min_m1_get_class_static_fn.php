<?php
function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

class P { 
  function a(){ return (static fn()=>get_class())(); }
  function b(){ return (static fn()=>array_map(fn($x)=>get_class(), [1]))(); }
  function c(){ return (static function(){ return get_class(); })(); }
  function d(){ return (fn()=>get_class())(); }
  static function e(){ return (static fn()=>get_class())(); }
  static function f(){ return (fn()=>get_class())(); }
  function g(){ return usort_cb(static fn()=>get_class()); }
}
function usort_cb($f){ return $f(); }
t('a', fn()=>(new P)->a()); t('b', fn()=>(new P)->b()); t('c', fn()=>(new P)->c()); t('d', fn()=>(new P)->d());
t('e', fn()=>P::e()); t('f', fn()=>P::f()); t('g', fn()=>(new P)->g());
