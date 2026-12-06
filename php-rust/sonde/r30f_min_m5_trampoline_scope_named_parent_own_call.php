<?php
set_error_handler(function($no,$s){ echo "[E$no:$s] "; return true; });
$n=0;
function t(callable $f){global $n;$n++;echo "#$n ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function st($f){ $r=new ReflectionFunction($f); $o=$r->getClosureThis(); return [$r->isStatic(),$r->getClosureScopeClass()?->getName(),is_object($o)?get_class($o):null,$r->getName()]; }
function b($g){ return $g===null?'NULL':$g(2); }
class P{ private function pm($a=0){return ['P::pm',get_class($this),$a];} function __call($n,$a){return ['P::call',get_class($this),$n,$a];} }
class K extends P{ function __call($n,$a){return ['K::call',get_class($this),$n,$a];} function i(){ return P::pm(...); } }
t(fn()=>st((new K)->i()));
t(fn()=>(new K)->i()(1));
t(fn()=>b((new K)->i()->bindTo(new K,'P')));
t(fn()=>b((new K)->i()->bindTo(new K,'K')));
