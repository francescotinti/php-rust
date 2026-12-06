<?php
set_error_handler(function($no,$s){echo "[E$no:$s]";return true;});
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",x($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function x($v){ if($v instanceof Closure) return 'Closure'; if($v instanceof UnitEnum) return 'enum:'.$v->name; if(is_object($v)) return 'obj:'.get_class($v); if(is_array($v)) return '['.implode(',',array_map(fn($k,$w)=>(is_int($k)?'':$k.'=>').x($w),array_keys($v),$v)).']'; return var_export($v,true);}
function nm($c){ $n=null; is_callable($c,false,$n); $r=new ReflectionFunction($c); $t=$r->getClosureThis(); $s=$r->getClosureScopeClass(); $cc=$r->getClosureCalledClass(); return [$n,$r->getName(),$t?get_class($t):null,$s?$s->name:null,$cc?$cc->name:null,$r->isStatic()];}

class P0{ private function m($a0=0){return ['P0::m',$a0];} protected function pr($x=1){return ['P0::pr',$x];} protected static function ps($x=1){return ['P0::ps',static::class,$x];}
 function mk0(){return $this->m(...);} function f0(){return Closure::fromCallable([$this,'m']);} function on($o){return $o->m(...);} function onpr($o){return $o->pr(...);} static function onps($k){return $k::ps(...);} function arr($o){return Closure::fromCallable([$o,'m']);} }
class P1 extends P0{ private function m($a1=0){return ['P1::m',$a1];} function mk1(){return $this->m(...);} function f1(){return Closure::fromCallable([$this,'m']);} function on1($o){return $o->m(...);} function onpr1($o){return $o->pr(...);} }
class P2 extends P1{ private function m($a2=0){return ['P2::m',$a2];} protected function pr($y=2){return ['P2::pr',$y];} function mk2(){return $this->m(...);} function on2($o){return $o->m(...);} }
class Sib extends P0{ protected function pr($s=3){return ['Sib::pr',$s];} function onpr($o){return $o->pr(...);} function sps($k){return $k::ps(...);} function onm($o){return $o->m(...);} }
class Out{ function onpr($o){return $o->pr(...);} function onm($o){return $o->m(...);} function f($o,$m){return Closure::fromCallable([$o,$m]);} }
$o=[new P0,new P1,new P2,new Sib];
foreach($o as $x) foreach(['mk0','f0','mk1','f1','mk2'] as $mk){ if(!method_exists($x,$mk)) continue; echo "-- ",get_class($x)," $mk\n";
 t(fn()=>nm($x->$mk())); t(fn()=>($x->$mk())(...['a0'=>1])); t(fn()=>($x->$mk())(...['a1'=>1])); t(fn()=>($x->$mk())(...['a2'=>1])); t(fn()=>call_user_func_array($x->$mk(),[5])); }
foreach($o as $from) foreach($o as $x) foreach(['on','on1','on2','arr','onm'] as $mk){ if(!method_exists($from,$mk)) continue; echo "-- ",get_class($from),"->$mk(",get_class($x),")\n";
 t(fn()=>nm($from->$mk($x))); t(fn()=>($from->$mk($x))(...['a0'=>1])); t(fn()=>($from->$mk($x))(...['a1'=>1])); t(fn()=>($from->$mk($x))(...['a2'=>1])); }
foreach($o as $from) foreach($o as $x) foreach(['onpr','onpr1'] as $mk){ if(!method_exists($from,$mk)) continue; echo "-- ",get_class($from),"->$mk(",get_class($x),")\n";
 t(fn()=>nm($from->$mk($x))); t(fn()=>($from->$mk($x))(...['x'=>7])); t(fn()=>($from->$mk($x))(...['y'=>7])); t(fn()=>($from->$mk($x))(...['s'=>7])); }
foreach($o as $x){ echo "-- Out ",get_class($x),"\n"; t(fn()=>nm((new Out)->onpr($x))); t(fn()=>nm((new Out)->onm($x))); t(fn()=>nm((new Out)->f($x,'m'))); t(fn()=>nm((new Out)->f($x,'pr'))); t(fn()=>nm($x->m(...))); t(fn()=>nm($x->pr(...))); }
foreach(['P0','P1','P2','Sib'] as $k){ echo "-- ps $k\n"; t(fn()=>nm(P0::onps($k))); t(fn()=>(P0::onps($k))(...['x'=>4])); t(fn()=>nm((new Sib)->sps($k))); t(fn()=>nm($k::ps(...))); t(fn()=>nm(Closure::fromCallable("$k::ps"))); }
