<?php
set_error_handler(function($no,$s){ echo "[E$no:$s] "; return true; });
$n=0;
function t(callable $f){global $n;$n++;echo "#$n ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function st($f){ $r=new ReflectionFunction($f); $o=$r->getClosureThis(); return [$r->isStatic(),$r->getClosureScopeClass()?->getName(),is_object($o)?get_class($o):null,$r->getName()]; }
function b($g){ return $g===null?'NULL':$g(2); }
class P{ public function um($a=0){return ['P::um',get_class($this),$a];} public static function us($a=0){return ['P::us',static::class,$a];} function __call($n,$a){return ['P::call',get_class($this),$n,$a];} static function __callStatic($n,$a){return ['P::cs',static::class,$n,$a];}
 function g($k){ $o=$this; $c=static::class; $k2=new K; switch($k){
  case 1: return Closure::fromCallable([$o::class,'um']); case 2: return Closure::fromCallable([$c,'um']); case 3: return Closure::fromCallable([get_class($k2),'um']); case 4: return Closure::fromCallable([$k2::class,'nope']);
  case 5: return Closure::fromCallable($c.'::us'); case 6: return Closure::fromCallable([$k2,'um']); case 7: return Closure::fromCallable([$k2,'nope']); case 8: return Closure::fromCallable('\\P::us'); case 9: return Closure::fromCallable(['\\P','um']); case 10: return Closure::fromCallable(['p','UM']); case 11: return Closure::fromCallable(['P','parent::um']); case 12: return Closure::fromCallable([$this,'parent::um']); case 13: return Closure::fromCallable('parent::us'); case 14: return Closure::fromCallable('self::us'); case 15: return Closure::fromCallable('static::us'); case 16: return Closure::fromCallable([$this,'self::um']); case 17: return Closure::fromCallable(['self','um']); case 18: return Closure::fromCallable(['static','um']); case 19: return Closure::fromCallable(['parent','um']); case 20: return Closure::fromCallable([$this,'P::um']); } } }
class K extends P{ public function um($a=0){return ['K::um',get_class($this),$a];} function kg($k){ return $this->g($k); } }
class C extends K{}
foreach(range(1,20) as $k) foreach(['P','K','C'] as $c){ t(fn()=>[st((new $c)->g($k)),(new $c)->g($k)(1)]); t(fn()=>b((new $c)->g($k)->bindTo(new C))); }
