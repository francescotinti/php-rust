<?php
set_error_handler(function($no,$s){ echo "[E$no:$s] "; return true; });
$n=0;
function t(callable $f){global $n;$n++;echo "#$n ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function st($f){ $r=new ReflectionFunction($f); $o=$r->getClosureThis(); return [$r->isStatic(),$r->getClosureScopeClass()?->getName(),is_object($o)?get_class($o):null,$r->getName()]; }
function b($g){ return $g===null?'NULL':$g(2); }
class P{ public function um($a=0){return ['P::um',get_class($this),$a];}
 static function stat($k){ switch($k){ case 1: return static::um(...); case 2: return self::um(...); case 3: return P::um(...); case 4: return Closure::fromCallable(['P','um']); } }
 function viaThis($k){ return $this->stat($k); } function viaSelf($k){ return self::stat($k); } }
t(fn()=>(new P)->viaThis(1)(1));
t(fn()=>(new P)->viaThis(2)(1));
t(fn()=>(new P)->viaThis(3)(1));
t(fn()=>(new P)->viaThis(4)(1));
t(fn()=>(new P)->viaSelf(1)(1));
t(fn()=>st((new P)->viaSelf(3)));
t(fn()=>P::stat(1)(1));
