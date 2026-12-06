<?php
set_error_handler(function($no,$s){ echo "[E$no:$s] "; return true; });
$n=0;
function t(callable $f){global $n;$n++;echo "#$n ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function st($f){ $r=new ReflectionFunction($f); $o=$r->getClosureThis(); return [$r->isStatic(),$r->getClosureScopeClass()?->getName(),is_object($o)?get_class($o):null,$r->getName()]; }
function b($g){ return $g===null?'NULL':$g(2); }
class P{ public function um($a=0){return ['P::um',get_class($this),$a];} protected function om($a=0){return ['P::om',get_class($this),$a];}
 function __call($n,$a){return ['P::call',get_class($this),$n,$a];} }
class K extends P{}
class C extends K{ protected function om($a=0){return ['C::om',get_class($this),$a];}
 function mk($k){ return function() use($k){ switch($k){ case 'om': return self::om(...); case 'um': return self::um(...); case 'nope': return self::nope(...);} }; } }
class X{ public function um($a=0){return ['X::um',get_class($this),$a];} function __call($n,$a){return ['X::call',get_class($this),$n,$a];} }
function mk($k,$o,$s){ $f=Closure::bind((new C)->mk($k),$o,$s); return $f(); }
t(fn()=>b(mk('om',new C,'K')->bindTo(new K,'P')));
t(fn()=>b(mk('om',new C,'K')->bindTo(new K)));
t(fn()=>b(mk('om',new K,'P')->bindTo(new K,'P')));
t(fn()=>b(mk('nope',new K,'P')->bindTo(new K,'P')));
t(fn()=>b(mk('nope',new K,'P')->bindTo(new K)));
t(fn()=>b(mk('nope',new K,'P')->bindTo(new C)));
t(fn()=>b(mk('um',new X,'X')->bindTo(new X)));
t(fn()=>b(mk('nope',new X,'X')->bindTo(new X)));
t(fn()=>b(mk('um',new K,'P')->bindTo(new K,'P')));
t(fn()=>b(mk('um',new K,'P')->bindTo(new K)));
t(fn()=>mk('um',new K,'P')->call(new K,3));
t(fn()=>mk('om',new C,'K')->call(new K,3));
