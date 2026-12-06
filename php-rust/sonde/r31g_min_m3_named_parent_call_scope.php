<?php
function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

class P { function im(){return 'im:'.get_class($this);}
  function tin($w){ return match($w){ 1=>Closure::fromCallable([static::class,'im']), 2=>Closure::fromCallable(static::class.'::im'), 3=>Closure::fromCallable(['K','im']), 4=>static::im(...), 5=>K::im(...) }; } }
class K extends P { function pName($w){ return P::tin($w); } function par($w){ return parent::tin($w); } function slf($w){ return self::tin($w); } function ths($w){ return $this->tin($w); } }
foreach(['pName','par','slf','ths'] as $m) foreach([1,2,3,4,5] as $w) t("$m$w", fn()=>(new K)->$m($w)());
