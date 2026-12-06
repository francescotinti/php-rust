<?php
set_error_handler(function($no,$s){echo "[E$no:$s]";return true;});
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",x($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function x($v){ if($v instanceof Closure) return 'Closure'; if($v instanceof UnitEnum) return 'enum:'.$v->name; if(is_object($v)) return 'obj:'.get_class($v); if(is_array($v)) return '['.implode(',',array_map(fn($k,$w)=>(is_int($k)?'':$k.'=>').x($w),array_keys($v),$v)).']'; return var_export($v,true);}
function nm($c){ $n=null; is_callable($c,false,$n); $r=new ReflectionFunction($c); $t=$r->getClosureThis(); $s=$r->getClosureScopeClass(); $cc=$r->getClosureCalledClass(); return [$n,$r->getName(),$t?get_class($t):null,$s?$s->name:null,$cc?$cc->name:null,$r->isStatic()];}

class M{ public $id='m';
 function __call($n,$a){return ['call',$n,$a];} static function __callStatic($n,$a){return ['cs',static::class,$n,$a];}
 private function hid($h=1){return ['hid',$h];} private static function shid($h=1){return ['shid',$h];} protected function pro($p=1){return ['pro',$p];}
 function imk($w){return match($w){1=>$this->zz(...),2=>self::zz(...),3=>static::zz(...),4=>M::zz(...),5=>Closure::fromCallable([$this,'zz']),6=>Closure::fromCallable('M::zz'),7=>Closure::fromCallable(['M','zz']),8=>Closure::fromCallable('self::zz'),9=>Closure::fromCallable([static::class,'zz']),10=>[$this,'zz'](...),11=>'M::zz'(...),12=>['M','zz'](...)};}
 static function smk($w){return match($w){2=>self::zz(...),3=>static::zz(...),4=>M::zz(...),6=>Closure::fromCallable('M::zz'),7=>Closure::fromCallable(['M','zz']),8=>Closure::fromCallable('self::zz'),9=>Closure::fromCallable([static::class,'zz']),11=>'M::zz'(...),12=>['M','zz'](...),13=>(new static)->zz(...),14=>Closure::fromCallable([new static,'zz'])};} }
class M2 extends M{ public $id='m2'; }
class OnlyCall{ function __call($n,$a){return ['oc',$n,$a];} function imk(){return [self::zz(...),static::zz(...),$this->zz(...)];} static function smk(){return static::zz(...);} }
class OnlyCS{ static function __callStatic($n,$a){return ['ocs',$n,$a];} function imk(){return [self::zz(...),static::zz(...),$this->zz(...)];} }
foreach([new M,new M2] as $m) for($w=1;$w<=12;$w++){ echo "-- i ",get_class($m)," $w\n";
 t(fn()=>nm($m->imk($w))); t(fn()=>($m->imk($w))(1,2)); t(fn()=>($m->imk($w))(...['k'=>1])); t(fn()=>call_user_func_array($m->imk($w),['k'=>1,'j'=>2])); t(fn()=>array_map($m->imk($w),[1])); }
foreach(['M','M2'] as $k) foreach([2,3,4,6,7,8,9,11,12,13,14] as $w){ echo "-- s $k $w\n";
 t(fn()=>nm($k::smk($w))); t(fn()=>($k::smk($w))(1,2)); t(fn()=>($k::smk($w))(...['k'=>1])); t(fn()=>call_user_func_array($k::smk($w),['k'=>1])); }
$m=new M;
t(fn()=>nm($m->hid(...))); t(fn()=>($m->hid(...))(...['h'=>1])); t(fn()=>nm(M::shid(...))); t(fn()=>(M::shid(...))(...['h'=>1]));
t(fn()=>nm($m->pro(...))); t(fn()=>(Closure::fromCallable([$m,'pro']))(...['p'=>1])); t(fn()=>(Closure::fromCallable([$m,'pro']))(3));
t(fn()=>nm(Closure::fromCallable('M::shid'))); t(fn()=>(Closure::fromCallable('M::shid'))(...['h'=>1]));
t(fn()=>nm(Closure::fromCallable('M::hid'))); t(fn()=>nm(M::hid(...))); t(fn()=>(M::hid(...))(4));
t(fn()=>array_map('nm',(new OnlyCall)->imk())); t(fn()=>array_map(fn($c)=>$c(1),(new OnlyCall)->imk()));
t(fn()=>nm(OnlyCall::smk())); t(fn()=>nm(OnlyCall::zz(...))); t(fn()=>nm((new OnlyCall)->zz(...)));
t(fn()=>array_map('nm',(new OnlyCS)->imk())); t(fn()=>nm(OnlyCS::zz(...))); t(fn()=>(OnlyCS::zz(...))(...['a'=>1])); t(fn()=>nm((new OnlyCS)->zz(...)));
t(fn()=>nm(Closure::fromCallable([new OnlyCS,'zz']))); t(fn()=>(Closure::fromCallable([new OnlyCS,'zz']))(1));
