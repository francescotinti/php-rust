<?php
function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

class P { function im(){return 'im:'.get_class($this);} function __call($n,$a){return "call:$n";} static function __callStatic($n,$a){return "cs:$n";}
  function a(){ return (static fn()=>static::magic(...))(); }
  function b(){ return (static fn()=>self::im(...))(); }
  function c(){ return (static fn()=>P::im(...))(); }
  function d(){ return (static fn()=>Closure::fromCallable([static::class,'im']))(); }
  function e(){ return (static fn()=>Closure::fromCallable('P::magic'))(); }
  function f(){ return (static function(){ return static::magic(...); })(); }
  function g(){ return (static fn()=>fn()=>static::magic(...))()(); }
  function h(){ return (static fn()=>P::magic())(); }
  function i(){ return (static fn()=>static::magic())(); }
  function j(){ return (static fn()=>call_user_func('P::magic'))(); }
  function k(){ return (static fn()=>is_callable([static::class,'im']))(); } }
foreach(range('a','k') as $i=>$m) t($i+1, function() use($m){ $r=(new P)->$m(); return $r instanceof Closure ? $r() : $r; });
