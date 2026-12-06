<?php
set_error_handler(function($no,$s){ echo "[E$no:$s] "; return true; });
$n=0;
function t(callable $f){global $n;$n++;echo "#$n ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function st($f){ $r=new ReflectionFunction($f); $o=$r->getClosureThis(); return [$r->isStatic(),$r->getClosureScopeClass()?->getName(),is_object($o)?get_class($o):null,$r->getName()]; }
function b($g){ return $g===null?'NULL':$g(2); }
class P{ public function um($a=0){return ['P::um',get_class($this),static::class,$a];} public static function us($a=0){return ['P::us',static::class,$a];} private static function ps($a=0){return ['P::ps',static::class,$a];}
 function __call($n,$a){return ['P::call',get_class($this),$n,$a];} static function __callStatic($n,$a){return ['P::cs',static::class,$n,$a];}
 function g($k){ switch($k){ case 1: return self::um(...); case 2: return static::um(...); case 3: return self::us(...); case 4: return static::us(...); case 5: return self::ps(...); case 6: return static::ps(...); case 7: return self::nope(...); case 8: return static::nope(...); case 9: return $this->us(...); case 10: return $this->ps(...); case 11: return Closure::fromCallable([$this,'us']); case 12: return Closure::fromCallable([$this,'nope']); } }
 static function sg($k){ switch($k){ case 3: return self::us(...); case 4: return static::us(...); case 5: return self::ps(...); case 6: return static::ps(...); case 7: return self::nope(...); case 8: return static::nope(...); } } }
class K extends P{}
class X{}
foreach(range(1,12) as $k) foreach(['P','K'] as $c){ $mk=fn()=>(new $c)->g($k);
 t(fn()=>b(Closure::bind($mk(),null,null)));
 t(fn()=>b(Closure::bind($mk(),null,'static')));
 t(fn()=>b(Closure::bind($mk(),null,'P')));
 t(fn()=>b(Closure::bind($mk(),null,'K')));
 t(fn()=>b(Closure::bind($mk(),new K,'static')));
 t(fn()=>b(Closure::bind($mk(),new K,'K')));
 t(fn()=>b(Closure::bind($mk(),new P,new K)));
 t(fn()=>b(Closure::bind($mk(),new X,'static')));
 t(fn()=>b($mk()->bindTo(new K)->bindTo(null)));
 t(fn()=>b($mk()->bindTo(new K)->bindTo(new P)));
}
foreach([3,4,5,6,7,8] as $k) foreach(['P','K'] as $c){ $mk=fn()=>$c::sg($k);
 t(fn()=>b(Closure::bind($mk(),null,'K'))); t(fn()=>b(Closure::bind($mk(),null,'static'))); t(fn()=>b(Closure::bind($mk(),new K))); t(fn()=>b($mk()->bindTo(null))); t(fn()=>$mk()->call(new K,1)); }
