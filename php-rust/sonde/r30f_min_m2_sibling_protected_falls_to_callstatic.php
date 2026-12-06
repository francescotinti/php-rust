<?php
set_error_handler(function($no,$s){ echo "[E$no:$s] "; return true; });
$n=0;
function t(callable $f){global $n;$n++;echo "#$n ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function st($f){ $r=new ReflectionFunction($f); $o=$r->getClosureThis(); return [$r->isStatic(),$r->getClosureScopeClass()?->getName(),is_object($o)?get_class($o):null,$r->getName()]; }
function b($g){ return $g===null?'NULL':$g(2); }
class P{ protected function om($a=0){return ['P::om',get_class($this),$a];}
 static function __callStatic($n,$a){return ['P::callStatic',static::class,$n,$a];} }
class C extends P{ protected function om($a=0){return ['C::om',get_class($this),$a];} }
class S extends P{
 function i($k){ switch($k){ case 1: return C::om(...); case 2: return Closure::fromCallable(['C','om']); case 3: return Closure::fromCallable('C::om'); } }
 static function s($k){ switch($k){ case 1: return C::om(...); case 2: return Closure::fromCallable(['C','om']); case 3: return Closure::fromCallable('C::om'); } }
}
t(fn()=>st((new S)->i(1)));
t(fn()=>(new S)->i(1)(1));
t(fn()=>st((new S)->i(2)));
t(fn()=>(new S)->i(2)(1));
t(fn()=>st((new S)->i(3)));
t(fn()=>(new S)->i(3)(1));
t(fn()=>st(S::s(1)));
t(fn()=>S::s(1)(1));
t(fn()=>S::s(2)(1));
t(fn()=>S::s(3)(1));
