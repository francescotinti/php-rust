<?php
set_error_handler(function($no,$s){ echo "[E$no:$s] "; return true; });
$n=0;
function t(callable $f){global $n;$n++;echo "#$n ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function st($f){ $r=new ReflectionFunction($f); $o=$r->getClosureThis(); return [$r->isStatic(),$r->getClosureScopeClass()?->getName(),is_object($o)?get_class($o):null,$r->getName()]; }
function b($g){ return $g===null?'NULL':$g(2); }
class P{ private function pm($a=0){return ['P::pm',get_class($this),$a];}
 function i(){ return static::pm(...); } function c(){ return (function(){ return static::pm(...); })(); } function a(){ return (fn()=>static::pm(...))(); } }
class K extends P{ private function pm($a=0){return ['K::pm',get_class($this),$a];} }
t(fn()=>(new K)->i()(1));
t(fn()=>(new K)->c()(1));
t(fn()=>(new K)->a()(1));
t(fn()=>(new P)->i()(1));
