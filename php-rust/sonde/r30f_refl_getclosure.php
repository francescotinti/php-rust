<?php
set_error_handler(function($no,$s){ echo "[E$no:$s] "; return true; });
$n=0;
function t(callable $f){global $n;$n++;echo "#$n ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function st($f){ $r=new ReflectionFunction($f); $o=$r->getClosureThis(); return [$r->isStatic(),$r->getClosureScopeClass()?->getName(),is_object($o)?get_class($o):null,$r->getName()]; }
function b($g){ return $g===null?'NULL':$g(2); }
class P{ private function pm($a=0){return ['P::pm',get_class($this),$a];} public function um($a=0){return ['P::um',get_class($this),$a];} public static function us($a=0){return ['P::us',static::class,$a];} }
class K extends P{ public function um($a=0){return ['K::um',get_class($this),$a];} }
class X{}
t(fn()=>st((new ReflectionMethod('P','um'))->getClosure(new P)));
t(fn()=>(new ReflectionMethod('P','um'))->getClosure(new K)(1));
t(fn()=>st((new ReflectionMethod('P','um'))->getClosure(new K)));
t(fn()=>(new ReflectionMethod('P','pm'))->getClosure(new K)(1));
t(fn()=>st((new ReflectionMethod('P','us'))->getClosure()));
t(fn()=>(new ReflectionMethod('P','us'))->getClosure()(1));
t(fn()=>(new ReflectionMethod('K','us'))->getClosure()(1));
t(fn()=>b((new ReflectionMethod('P','um'))->getClosure(new P)->bindTo(new K)));
t(fn()=>b((new ReflectionMethod('P','um'))->getClosure(new P)->bindTo(new X)));
t(fn()=>b((new ReflectionMethod('P','um'))->getClosure(new P)->bindTo(null)));
t(fn()=>b((new ReflectionMethod('P','um'))->getClosure(new P)->bindTo(new P,'K')));
t(fn()=>b((new ReflectionMethod('P','pm'))->getClosure(new P)->bindTo(new K)));
t(fn()=>b((new ReflectionMethod('P','us'))->getClosure()->bindTo(new P)));
t(fn()=>b((new ReflectionMethod('P','us'))->getClosure()->bindTo(null,'K')));
t(fn()=>(new ReflectionMethod('P','um'))->getClosure(new P)->call(new K,3));
t(fn()=>(new ReflectionMethod('P','pm'))->getClosure(new P)->call(new K,3));
t(fn()=>(new ReflectionMethod('P','um'))->getClosure(new P)->call(new X,3));
t(fn()=>(new ReflectionMethod('P','um'))->getClosure(new X));
t(fn()=>(new ReflectionMethod('P','um'))->getClosure());
t(fn()=>(new ReflectionMethod('P','um'))->invoke(new K,5));
t(fn()=>(new ReflectionMethod('P','pm'))->invoke(new K,5));
t(fn()=>(new ReflectionFunction((new K)->um(...)))->invoke(6));
t(fn()=>(new ReflectionFunction(P::us(...)))->invoke(6));
t(fn()=>(new ReflectionFunction((new K)->um(...)))->invokeArgs([7]));
t(fn()=>Closure::fromCallable((new ReflectionMethod('P','um'))->getClosure(new K))(8));
