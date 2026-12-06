<?php
set_error_handler(function($no,$s){ echo "[E$no:$s] "; return true; });
$n=0;
function t(callable $f){global $n;$n++;echo "#$n ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function st($f){ $r=new ReflectionFunction($f); $o=$r->getClosureThis(); return [$r->isStatic(),$r->getClosureScopeClass()?->getName(),is_object($o)?get_class($o):null,$r->getName()]; }
function b($g){ return $g===null?'NULL':$g(2); }
class P{ private function pm($a=0){return ['P::pm',get_class($this),$a];} public function um($a=0){return ['P::um',get_class($this),$a];} public static function us($a=0){return ['P::us',static::class,$a];}
 function i($c,$m){ return [is_callable([$c,$m]), is_callable("$c::$m")]; }
 function cu($c,$m){ return call_user_func([$c,$m],1); }
 function cus($c,$m){ return call_user_func("$c::$m",1); }
 function am($c,$m){ return array_map([$c,$m],[1]); }
 function cufa($c,$m){ return call_user_func_array([$c,$m],['a'=>1]); }
 static function si($c,$m){ return [is_callable([$c,$m]), is_callable("$c::$m")]; }
 static function scu($c,$m){ return call_user_func([$c,$m],1); }
}
class K extends P{ private function pm($a=0){return ['K::pm',get_class($this),$a];} public function um($a=0){return ['K::um',get_class($this),$a];} }
class S extends P{ public function um($a=0){return ['S::um',get_class($this),$a];} }
foreach(['P','K','S'] as $c) foreach(['pm','um','us'] as $m){
 t(fn()=>(new K)->i($c,$m)); t(fn()=>(new K)->cu($c,$m)); t(fn()=>(new K)->cus($c,$m)); t(fn()=>(new K)->am($c,$m)); t(fn()=>(new K)->cufa($c,$m));
}
foreach(['P','K'] as $c) foreach(['pm','um','us'] as $m){ t(fn()=>P::si($c,$m)); t(fn()=>P::scu($c,$m)); t(fn()=>(new P)->cu($c,$m)); }
