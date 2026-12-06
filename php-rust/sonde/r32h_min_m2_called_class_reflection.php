<?php
function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

class P { static function sm(){ return 'sm:'.static::class; }
  function cc($f){ return (new ReflectionFunction($f))->getClosureCalledClass()?->name; }
  function a(){ return $this->cc([$this,'sm'](...)); }
  function b(){ return $this->cc($this->sm(...)); }
  function c(){ return $this->cc(static fn()=>1); }
  function d(){ return $this->cc(static function(){}); }
  function e(){ $k=new K; return $this->cc([$k,'sm'](...)); }
  function f(){ $k=new K; return $this->cc($k->sm(...)); }
  function g(){ return $this->cc(Closure::fromCallable([$this,'sm'])); }
  function h(){ return $this->cc(static::sm(...)); }
  function i(){ return $this->cc($this::sm(...)); }
  function j(){ $x=[$this,'sm']; return $this->cc($x(...)); }
  function k(){ return $this->cc(fn()=>1); }
}
class K extends P {}
function cc($f){ return (new ReflectionFunction($f))->getClosureCalledClass()?->name; }
foreach(['a','b','c','d','e','f','g','h','i','j','k'] as $m){ t("P$m", fn()=>(new P)->$m()); t("K$m", fn()=>(new K)->$m()); }
t('top1', fn()=>cc([new K,'sm'](...))); t('top2', fn()=>cc((new K)->sm(...)));
