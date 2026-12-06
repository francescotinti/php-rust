<?php
function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

class P { function im(){return 'im:'.get_class($this);} static function sm(){return 'sm:'.static::class;} private function pv(){return 'pv';} private static function ps(){return 'ps';}
  function mk($w){ $a=['P','im']; $b='P::im'; $c=[static::class,'sm']; $d=[$this,'pv']; $e=['P','pv']; $f='P::ps'; $g=[self::class,'ps']; $h='static::sm'; $i=[$this,'sm']; $j=['K','im']; $k=fn()=>'cl'; $l='strrev'; $m=$this; $n=[new K,'pv']; $o=['P','nope'];
    return match($w){ 1=>$a(...),2=>$b(...),3=>$c(...),4=>$d(...),5=>$e(...),6=>$f(...),7=>$g(...),8=>$h(...),9=>$i(...),10=>$j(...),11=>$k(...),12=>$l(...),13=>$m(...),14=>$n(...),15=>$o(...) }; }
  static function smk($w){ $a=['P','im']; $b='P::im'; $c=[static::class,'sm']; $e=['P','pv']; $f='P::ps'; $g=[self::class,'ps']; $j=['K','im']; $n=[new K,'pv']; $o=['P','nope'];
    return match($w){ 1=>$a(...),2=>$b(...),3=>$c(...),5=>$e(...),6=>$f(...),7=>$g(...),10=>$j(...),14=>$n(...),15=>$o(...) }; }
  function __invoke(){ return 'inv'; } }
class K extends P { }
class U { function mk($w){ $a=['P','im']; $b='P::im'; $c=['K','sm']; $e=['P','pv']; $f='P::ps'; $n=[new K,'pv'];  return match($w){ 1=>$a(...),2=>$b(...),3=>$c(...),5=>$e(...),6=>$f(...),14=>$n(...) }; } }
foreach(range(1,15) as $w){ t("P.mk$w", fn()=>(new P)->mk($w)('abc')); t("K.mk$w", fn()=>(new K)->mk($w)('abc')); }
foreach([1,2,3,5,6,7,10,14,15] as $w){ t("P::smk$w", fn()=>P::smk($w)()); t("K::smk$w", fn()=>K::smk($w)()); t("K.smk$w", fn()=>(new K)->smk($w)()); }
foreach([1,2,3,5,6,14] as $w){ t("U.mk$w", fn()=>(new U)->mk($w)()); }
