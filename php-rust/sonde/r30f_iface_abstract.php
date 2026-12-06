<?php
set_error_handler(function($no,$s){ echo "[E$no:$s] "; return true; });
$n=0;
function t(callable $f){global $n;$n++;echo "#$n ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function st($f){ $r=new ReflectionFunction($f); $o=$r->getClosureThis(); return [$r->isStatic(),$r->getClosureScopeClass()?->getName(),is_object($o)?get_class($o):null,$r->getName()]; }
function b($g){ return $g===null?'NULL':$g(2); }
interface I{ const Z=7; function im($a=0); static function is($a=0); }
abstract class A implements I{ abstract function am($a=0); abstract static function as_($a=0); function g($k){ switch($k){ case 1: return static::am(...); case 2: return self::am(...); case 3: return A::am(...); case 4: return Closure::fromCallable(['A','am']); case 5: return Closure::fromCallable(['I','im']); case 6: return static::as_(...); case 7: return self::as_(...); case 8: return Closure::fromCallable('A::as_'); case 9: return Closure::fromCallable('I::is'); case 10: return I::im(...); case 11: return Closure::fromCallable([$this,'im']); case 12: return self::is(...); case 13: return static::is(...); } }
 static function sg($k){ switch($k){ case 1: return static::am(...); case 2: return self::as_(...); case 3: return static::as_(...); case 4: return Closure::fromCallable('A::as_'); case 5: return A::is(...); case 6: return I::is(...);} } }
class B extends A{ function am($a=0){return ['B::am',get_class($this),$a,self::Z];} static function as_($a=0){return ['B::as_',static::class,$a];} function im($a=0){return ['B::im',get_class($this),$a];} static function is($a=0){return ['B::is',static::class,$a];} }
class B2 extends B{}
foreach(range(1,13) as $k) foreach(['B','B2'] as $c){ t(fn()=>st((new $c)->g($k))); t(fn()=>(new $c)->g($k)(1)); t(fn()=>b((new $c)->g($k)->bindTo(new B2))); }
foreach(range(1,6) as $k) foreach(['A','B','B2'] as $c){ t(fn()=>st($c::sg($k))); t(fn()=>$c::sg($k)(1)); }
