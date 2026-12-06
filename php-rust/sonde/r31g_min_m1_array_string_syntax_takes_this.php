<?php
function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

class P { function im(){return 'im:'.get_class($this);} function __call($n,$a){return "call:$n";} static function __callStatic($n,$a){return "cs:$n";}
  function a(){ return ['P','im'](...); } function b(){ return 'P::im'(...); } function c(){ $x=[static::class,'im']; return $x(...); } function d(){ $s='P::im'; return $s(...); }
  function e(){ return ['P','magic'](...); } function f(){ return 'P::magic'(...); }
  function g(){ return ['P','im'](); } function h(){ return 'P::im'(); } }
t(1, fn()=>(new P)->a()());
t(2, fn()=>(new P)->b()());
t(3, fn()=>(new P)->c()());
t(4, fn()=>(new P)->d()());
t(5, fn()=>(new P)->e()());
t(6, fn()=>(new P)->f()());
t(7, fn()=>(new P)->g());
t(8, fn()=>(new P)->h());
