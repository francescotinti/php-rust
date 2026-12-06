<?php
set_error_handler(function($no,$s){ echo "[E$no:$s] "; return true; });
$n=0;
function t(callable $f){global $n;$n++;echo "#$n ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function st($f){ $r=new ReflectionFunction($f); $o=$r->getClosureThis(); return [$r->isStatic(),$r->getClosureScopeClass()?->getName(),is_object($o)?get_class($o):null,$r->getName()]; }
function b($g){ return $g===null?'NULL':$g(2); }
class P{ public function um($a=0){return ['P::um',get_class($this),$a];} public static function us($a=0){return ['P::us',static::class,$a];} private function pm($a=0){return ['P::pm',get_class($this),$a];}
 function __call($n,$a){return ['P::call',get_class($this),$n,$a];} static function __callStatic($n,$a){return ['P::cs',static::class,$n,$a];}
 static function stat($k){ switch($k){ case 1: return static::um(...); case 2: return self::um(...); case 3: return P::um(...); case 4: return Closure::fromCallable(['P','um']); case 5: return static::nope(...); case 6: return self::nope(...); case 7: return Closure::fromCallable(['P','nope']); case 8: return static::pm(...); case 9: return Closure::fromCallable('P::nope'); case 10: return static::us(...);} }
 function viaThis($k){ return $this->stat($k); } function viaStatic($k){ return static::stat($k); } function viaSelf($k){ return self::stat($k); } function viaObj($k){ $o=$this; return $o::stat($k); }
 function nested($k){ return (static function() use($k){ return P::stat($k); })(); }
 function inner($k){ return K::deep($k); }
 static function deep($k){ return (fn()=>self::stat($k))(); }
}
class K extends P{}
class X{}
foreach(range(1,10) as $k) foreach(['viaThis','viaStatic','viaSelf','viaObj','nested','inner'] as $v) foreach(['P','K'] as $c){
 t(fn()=>[st((new $c)->$v($k)), (new $c)->$v($k)(1)]);
 t(fn()=>b((new $c)->$v($k)->bindTo(new K)));
}
