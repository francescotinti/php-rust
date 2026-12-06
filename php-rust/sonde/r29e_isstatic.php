<?php
set_error_handler(function($no,$s){echo "[E$no:$s]";return true;});
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",x($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function x($v){ if($v instanceof Closure) return 'Closure'; if($v instanceof UnitEnum) return 'enum:'.$v->name; if(is_object($v)) return 'obj:'.get_class($v); if(is_array($v)) return '['.implode(',',array_map(fn($k,$w)=>(is_int($k)?'':$k.'=>').x($w),array_keys($v),$v)).']'; return var_export($v,true);}
function nm($c){ $n=null; is_callable($c,false,$n); $r=new ReflectionFunction($c); $t=$r->getClosureThis(); $s=$r->getClosureScopeClass(); $cc=$r->getClosureCalledClass(); return [$n,$r->getName(),$t?get_class($t):null,$s?$s->name:null,$cc?$cc->name:null,$r->isStatic()];}

class S{ public $id=1;
 function im($a=1){return ['im',isset($this)?$this->id:'nothis',$a];}
 static function sm($a=1){return ['sm',static::class,$a];}
 private function pim($a=1){return ['pim',isset($this)?$this->id:'nothis',$a];}
 public function __call($n,$a){return ['call',$this->id,$n,$a];}
 public static function __callStatic($n,$a){return ['cs',static::class,$n,$a];}
 function give($w){return match($w){'st_nope'=>static::nope(...),'se_nope'=>self::nope(...),'st_im'=>static::im(...),'se_im'=>self::im(...),'st_pim'=>static::pim(...),'se_pim'=>self::pim(...),'st_sm'=>static::sm(...),'se_sm'=>self::sm(...),'th_nope'=>$this->nope(...),'th_sm'=>$this->sm(...),'S_nope'=>S::nope(...),'S_im'=>S::im(...),
   'f_st_nope'=>Closure::fromCallable('static::nope'),'f_se_nope'=>Closure::fromCallable('self::nope'),'f_S_nope'=>Closure::fromCallable('S::nope'),'f_arr_nope'=>Closure::fromCallable(['S','nope']),'f_S_im'=>Closure::fromCallable(['S','im']),'f_th_sm'=>Closure::fromCallable([$this,'sm'])};}
}
class S2 extends S{ public $id=2; }
$W=['st_nope','se_nope','st_im','se_im','st_pim','se_pim','st_sm','se_sm','th_nope','th_sm','S_nope','S_im','f_st_nope','f_se_nope','f_S_nope','f_arr_nope','f_S_im','f_th_sm'];
foreach([new S,new S2] as $s) foreach($W as $w){
 echo "-- $w\n";
 t(fn()=>(new ReflectionFunction($s->give($w)))->isStatic());
 t(fn()=>(new ReflectionFunction($s->give($w)))->getClosureThis()?->id);
 t(fn()=>($s->give($w))(5));
 t(fn()=>x($s->give($w)->bindTo(new S2)));
 t(fn()=>($s->give($w)->bindTo(new S2))(6));
 t(fn()=>x(Closure::bind($s->give($w),new S,S::class)));
 t(fn()=>$s->give($w)->call(new S2,7));
 t(fn()=>x($s->give($w)->bindTo(null)));
 t(fn()=>x($s->give($w)->bindTo(null,S2::class)));
 t(fn()=>x($s->give($w)->bindTo(new S2,'static')));
}
