<?php
set_error_handler(function($no,$s){ echo "[E$no:$s] "; return true; });
$n=0;
function t(callable $f){global $n;$n++;echo "#$n ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function st($f){ $r=new ReflectionFunction($f); $o=$r->getClosureThis(); return [$r->isStatic(),$r->getClosureScopeClass()?->getName(),is_object($o)?get_class($o):null,$r->getName()]; }
function b($g){ return $g===null?'NULL':$g(2); }
class P{ private function pm($a=0){return ['P::pm',get_class($this),$a];} public function um($a=0){return ['P::um',get_class($this),$a];} public static function us($a=0){return ['P::us',static::class,$a];}
 function __call($n,$a){return ['P::call',get_class($this),$n,$a];} static function __callStatic($n,$a){return ['P::cs',static::class,$n,$a];}
 function g($k){ switch($k){ case 'pm': return $this->pm(...); case 'um': return $this->um(...); case 'us': return static::us(...); case 'nope': return $this->nope(...); case 'snope': return static::nope(...); case 'plain': return function($a=0){ return ['plain',get_class($this),$a]; }; } } }
class K extends P{ private function pm($a=0){return ['K::pm',get_class($this),$a];} }
class X{}
foreach(['pm','um','us','nope','snope','plain'] as $k){
 $mk=fn()=>Closure::fromCallable(Closure::fromCallable((new P)->g($k)));
 t(fn()=>st($mk()));
 t(fn()=>$mk()(1));
 t(fn()=>b($mk()->bindTo(new K)));
 t(fn()=>b($mk()->bindTo(new X)));
 t(fn()=>b($mk()->bindTo(null)));
 t(fn()=>b($mk()->bindTo(new K,'K')));
 t(fn()=>b(Closure::bind($mk(),new K,'P')));
 t(fn()=>$mk()->call(new K,3));
 t(fn()=>$mk()->call(new X,3));
 t(fn()=>b($mk()->bindTo(new K)->bindTo(new P)));
 t(fn()=>b(($mk())(...)->bindTo(new K)));
 t(fn()=>b($mk()->__invoke(...)));
}
