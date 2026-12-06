<?php
set_error_handler(function($no,$s){echo "[E$no:$s]";return true;});
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",x($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function x($v){ if($v instanceof Closure) return 'Closure'; if($v instanceof UnitEnum) return 'enum:'.$v->name; if(is_object($v)) return 'obj:'.get_class($v); if(is_array($v)) return '['.implode(',',array_map(fn($k,$w)=>(is_int($k)?'':$k.'=>').x($w),array_keys($v),$v)).']'; return var_export($v,true);}
function nm($c){ $n=null; is_callable($c,false,$n); $r=new ReflectionFunction($c); $t=$r->getClosureThis(); $s=$r->getClosureScopeClass(); $cc=$r->getClosureCalledClass(); return [$n,$r->getName(),$t?get_class($t):null,$s?$s->name:null,$cc?$cc->name:null,$r->isStatic()];}

trait T{ private function tp($a=1,$b=2){return [__METHOD__,__CLASS__,__FUNCTION__,static::class,$a,$b];} public static function ts($a=1,$b=2){return [__METHOD__,__CLASS__,static::class,$a,$b];}
 protected function tq($a=1){return [__METHOD__,$a];} abstract function ab($z);
 function mk($w){return match($w){'tp'=>$this->tp(...),'ts'=>Closure::fromCallable('self::ts'),'tq'=>$this->tq(...),'al'=>$this->al(...),'sal'=>Closure::fromCallable([$this,'sal']),'ab'=>$this->ab(...),'un'=>$this->undef(...),'ftp'=>Closure::fromCallable([$this,'tp']),'fal'=>Closure::fromCallable([$this,'al'])};}
 static function smk($w){return match($w){'ts'=>Closure::fromCallable('static::ts'),'sal'=>Closure::fromCallable([static::class,'sal']),'fts'=>Closure::fromCallable([self::class,'ts']),'fsal'=>Closure::fromCallable(self::class.'::sal')};} }
class C1{ use T{tp as public al; ts as protected sal; tq as private rq;} function ab($z=0){return ['C1ab',$z];} function __call($n,$a){return ['call',$n,$a];} }
class C2 extends C1{ function ab($z=1){return ['C2ab',$z];} }
class C3{ use T; function ab($z=0){return 'C3ab';} function tq($a=9){return ['C3tq',$a];} }
abstract class AB{ abstract protected function am($x=1); function mk(){return $this->am(...);} static function smk(){return static::as(...);} abstract static function as($y=2); function fmk(){return Closure::fromCallable([$this,'am']);} }
class AC extends AB{ protected function am($x=3,$extra=4){return [__METHOD__,$x,$extra];} static function as($y=5,$more=6){return [__METHOD__,static::class,$y,$more];} }
interface IF1{ function im($k=1); static function is($k=1); }
class IC implements IF1{ function im($k=2,$l=3){return [__METHOD__,$k,$l];} static function is($k=4,$l=5){return [__METHOD__,$k,$l];} }
function viaI(IF1 $o){return [$o->im(...),$o::is(...)];}
foreach([new C1,new C2] as $o) foreach(['tp','ts','tq','al','sal','ab','un','ftp','fal'] as $w){
 t(fn()=>nm($o->mk($w)));
 t(fn()=>($o->mk($w))(...['a'=>7]));
 t(fn()=>call_user_func_array($o->mk($w),['b'=>7]));
 t(fn()=>call_user_func_array($o->mk($w),['z'=>7]));
}
foreach(['C1','C2'] as $k) foreach(['ts','sal','fts','fsal'] as $w){ t(fn()=>nm($k::smk($w))); t(fn()=>($k::smk($w))(...['b'=>3])); }
$c3=new C3;
t(fn()=>nm($c3->mk('tq'))); t(fn()=>($c3->mk('tq'))(...['a'=>3]));
t(fn()=>nm($c3->mk('tp'))); t(fn()=>nm($c3->tq(...))); t(fn()=>nm(C3::ts(...))); t(fn()=>(C3::ts(...))(...['b'=>1]));
t(fn()=>nm((new C1)->al(...))); t(fn()=>((new C1)->al(...))(...['b'=>4]));
t(fn()=>nm((new C1)->rq(...))); t(fn()=>((new C1)->rq(...))(...['a'=>4]));
t(fn()=>nm((new C1)->tp(...))); t(fn()=>((new C1)->tp(...))(...['a'=>4]));
t(fn()=>nm(C1::sal(...)));
t(fn()=>nm(T::ts(...)));
$ac=new AC;
t(fn()=>nm($ac->mk())); t(fn()=>($ac->mk())(...['extra'=>1])); t(fn()=>($ac->mk())(...['x'=>1]));
t(fn()=>nm(AC::smk())); t(fn()=>(AC::smk())(...['more'=>1])); t(fn()=>(AC::smk())(...['y'=>1]));
t(fn()=>nm($ac->fmk())); t(fn()=>($ac->fmk())(...['extra'=>1]));
t(fn()=>nm(AB::smk()));
t(fn()=>(AB::smk())());
t(fn()=>nm(AB::as(...)));
t(fn()=>array_map('nm',viaI(new IC)));
t(fn()=>(viaI(new IC)[0])(...['l'=>9])); t(fn()=>(viaI(new IC)[1])(...['l'=>9]));
t(fn()=>nm(IF1::is(...)));
t(fn()=>nm(Closure::fromCallable('IF1::is')));
