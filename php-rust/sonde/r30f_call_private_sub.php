<?php
set_error_handler(function($no,$s){ echo "[E$no:$s] "; return true; });
$n=0;
function t(callable $f){global $n;$n++;echo "#$n ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function st($f){ $r=new ReflectionFunction($f); $o=$r->getClosureThis(); return [$r->isStatic(),$r->getClosureScopeClass()?->getName(),is_object($o)?get_class($o):null,$r->getName()]; }
function b($g){ return $g===null?'NULL':$g(2); }
class P{ private $v='pv'; private function pm($a=0){return ['P::pm',get_class($this),$this->v,$a];} protected function om($a=0){return ['P::om',get_class($this),$a];}
 function g($k){ switch($k){ case 'pm': return $this->pm(...); case 'om': return $this->om(...); case 'fc': return Closure::fromCallable([$this,'pm']); case 'self': return self::pm(...); case 'static': return static::om(...); } } }
class K extends P{ private $v='kv'; private function pm($a=0){return ['K::pm',get_class($this),$this->v,$a];} protected function om($a=0){return ['K::om',get_class($this),$a];} function kg(){ return $this->pm(...);} }
class C extends K{}
class X{}
foreach(['pm','om','fc','self','static'] as $k) foreach(['P','K','C'] as $mkc){
 $mk=fn()=>(new $mkc)->g($k);
 t(fn()=>$mk()(1));
 foreach(['P','K','C','X'] as $t){ t(fn()=>$mk()->call(new $t,3)); t(fn()=>b($mk()->bindTo(new $t))); }
}
t(fn()=>(new C)->kg()->call(new K,1)); t(fn()=>(new C)->kg()->call(new P,1)); t(fn()=>(new K)->kg()->call(new C,1));
