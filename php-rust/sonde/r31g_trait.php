<?php
function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

trait T { function ti(){return 'ti:'.static::class;} static function ts(){return 'ts:'.static::class;} private function tp(){return 'tp';} private static function tps(){return 'tps';}
  function mk($w){ return match($w){ 1=>[self::class,'ti'](...), 2=>[static::class,'ts'](...), 3=>[self::class,'tp'](...), 4=>[self::class,'tps'](...), 5=>$this->ti(...), 6=>$this->tp(...), 7=>$this->ts(...), 8=>$this->nope(...), 9=>Closure::fromCallable([$this,'tp']), 10=>Closure::fromCallable(self::class.'::ts'), 11=>Closure::fromCallable([self::class,'tps']), 12=>Closure::fromCallable([self::class,'tp']), 13=>(self::class.'::tp')(...), 14=>$this::tps(...), 15=>$this::tp(...), 16=>(__CLASS__)::tp(...), 17=>[__CLASS__,'ti'](...) }; }
  static function smk($w){ return match($w){ 1=>[self::class,'ti'](...), 2=>[static::class,'ts'](...), 3=>[self::class,'tp'](...), 4=>[self::class,'tps'](...), 8=>[static::class,'nope'](...), 11=>Closure::fromCallable([self::class,'tps']), 12=>Closure::fromCallable([self::class,'tp']), 13=>Closure::fromCallable(self::class.'::ti'), 16=>(__CLASS__)::tps(...), 17=>[__CLASS__,'ti'](...) }; }
  function viaThis($w){ return $this->smk($w); } function viaSelf($w){ return self::smk($w); }
}
class A { use T; }
class B extends A {}
class C2 { use T { ti as public ali; ts as public alis; tp as public pubtp; mk as protected pmk; } function go($w){ return $this->pmk($w); }
  function al($w){ return match($w){ 1=>self::ali(...), 2=>self::alis(...), 3=>$this->pubtp(...), 4=>static::alis(...), 5=>self::pubtp(...), 6=>self::tp(...), 7=>static::tps(...), 8=>C2::ti(...)}; } static function sal($w){ return match($w){ 1=>self::ali(...), 2=>self::alis(...), 3=>static::pubtp(...), 6=>self::tp(...), 7=>static::tps(...), 8=>C2::ti(...) }; } }
class C3 extends C2 {}
foreach(range(1,17) as $w){ t("A.mk$w", fn()=>(new A)->mk($w)()); t("B.mk$w", fn()=>(new B)->mk($w)()); t("C2.go$w", fn()=>(new C2)->go($w)());  t("C3.go$w", fn()=>(new C3)->go($w)()); }
foreach([1,2,3,4,8,11,12,13,16,17] as $w){ t("A.smk$w", fn()=>A::smk($w)()); t("B.smk$w", fn()=>B::smk($w)()); t("A.vt$w", fn()=>(new A)->viaThis($w)()); t("B.vs$w", fn()=>(new B)->viaSelf($w)()); }
foreach([1,2,3,4,5,6,7,8] as $w){ t("C2.al$w", fn()=>(new C2)->al($w)()); t("C3.al$w", fn()=>(new C3)->al($w)()); }
foreach([1,2,3,6,7,8] as $w){ t("C2.sal$w", fn()=>C2::sal($w)()); t("C2.isal$w", fn()=>(new C2)->sal($w)()); t("C3.isal$w", fn()=>(new C3)->sal($w)()); }
t('x1', fn()=>T::ts(...)());
t('x2', fn()=>A::ti(...));
t('x3', fn()=>A::tp(...));
t('x4', fn()=>(new B)->tp(...));
t('x5', fn()=>C2::alis(...)());
t('x6', fn()=>(new ReflectionFunction((new C2)->ali(...)))->getName());
t('x7', fn()=>(new ReflectionFunction(C2::alis(...)))->getName());
t('x8', fn()=>(new C2)->pubtp(...)());
t('x9', fn()=>T::ti(...));
t('x10', fn()=>T::tps(...));
