<?php
function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

interface I { const X = 1; static function is(); function im(); }
abstract class Abs implements I { abstract static function as(); abstract function am(); static function is(){return 'is:'.static::class;} function im(){return 'im';}
  static function mk($w){ return match($w){1=>static::as(...),2=>self::as(...),3=>static::am(...),4=>self::is(...),5=>I::is(...),6=>Abs::as(...)}; }
  function imk($w){ return match($w){1=>static::as(...),2=>self::as(...),3=>static::am(...),4=>self::am(...),5=>$this->am(...),6=>I::im(...),7=>Abs::am(...),8=>I::is(...)}; } }
class Con extends Abs { static function as(){return 'as:'.static::class;} function am(){return 'am';} }
enum E: int implements I { case A=1; case B=2; const D = self::A;
  static function is(){return 'eis';} function im(){return 'eim:'.$this->name;} private function pv(){return 'pv'.$this->value;} static function ss($x=0){return "ss$x";}
  function mk($w){ return match($w){1=>self::im(...),2=>static::im(...),3=>self::pv(...),4=>$this->pv(...),5=>self::ss(...),6=>static::ss(...),7=>E::im(...),8=>self::B->im(...),9=>self::cases(...),10=>self::from(...),11=>self::tryFrom(...),12=>$this->nope(...),13=>self::nope(...)}; }
  static function smk($w){ return match($w){1=>self::im(...),2=>static::im(...),3=>self::pv(...),5=>self::ss(...),6=>static::ss(...),9=>self::cases(...),10=>static::from(...),13=>self::nope(...)}; } }
foreach([1,2,3,4,5,6] as $w){ t("Con.mk$w", fn()=>Con::mk($w)()); t("Abs.mk$w", fn()=>Abs::mk($w)()); }
foreach([1,2,3,4,5,6,7,8] as $w){ t("Con.imk$w", fn()=>(new Con)->imk($w)()); }
foreach([1,2,3,4,5,6,7,8,12,13] as $w){ t("E.mk$w", fn()=>E::A->mk($w)()); }
t("E.mk9", fn()=>count(E::A->mk(9)())); t("E.mk10", fn()=>E::A->mk(10)(2)->name); t("E.mk11", fn()=>E::A->mk(11)(9));
foreach([1,2,3,5,6,13] as $w){ t("E.smk$w", fn()=>E::smk($w)()); t("E.ismk$w", fn()=>E::B->smk($w)()); }
t("E.smk9", fn()=>count(E::smk(9)())); t("E.smk10", fn()=>E::smk(10)(1)->name);
t('g1', fn()=>I::is(...));
t('g2', fn()=>I::im(...));
t('g3', fn()=>Abs::as(...));
t('g4', fn()=>Abs::am(...));
t('g5', fn()=>Closure::fromCallable('I::is'));
t('g6', fn()=>Closure::fromCallable(['Abs','as']));
t('g7', fn()=>Closure::fromCallable(['Abs','am']));
t('g8', fn()=>Closure::fromCallable('I::im'));
t('g9', fn()=>E::im(...));
t('g10', fn()=>E::pv(...));
t('g11', fn()=>E::A->pv(...));
t('g12', fn()=>E::from(...)(2)->name);
t('g13', fn()=>E::A::ss(...)(3));
t('g14', fn()=>(E::D)->im(...)());
t('g15', fn()=>Closure::fromCallable([E::B,'im'])());
t('g16', fn()=>Closure::fromCallable([E::B,'pv']));
t('g17', fn()=>Closure::fromCallable('E::im'));
t('g18', fn()=>array_map(E::A->im(...), [1]));
t('g19', fn()=>Con::is(...)());
t('g20', fn()=>Abs::is(...)());
