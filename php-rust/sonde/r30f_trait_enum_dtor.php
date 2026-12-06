<?php
set_error_handler(function($no,$s){ echo "[E$no:$s] "; return true; });
$n=0;
function t(callable $f){global $n;$n++;echo "#$n ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function st($f){ $r=new ReflectionFunction($f); $o=$r->getClosureThis(); return [$r->isStatic(),$r->getClosureScopeClass()?->getName(),is_object($o)?get_class($o):null,$r->getName()]; }
function b($g){ return $g===null?'NULL':$g(2); }
trait T{ private function tp($a=0){return ['T::tp',get_class($this),$a];} public static function ts($a=0){return ['T::ts',static::class,$a];}
 function tg($k){ switch($k){ case 1: return $this->tp(...); case 2: return Closure::fromCallable([static::class,'ts']); case 3: return Closure::fromCallable([self::class,'tp']); case 4: return Closure::fromCallable([$this,'tp']); case 5: return Closure::fromCallable(static::class.'::ts'); case 6: return Closure::fromCallable(self::class.'::ts'); } } }
class A{ use T; } class B extends A{} class U{ use T { tp as public ap; ts as as2; } }
enum E:int{ case One=1; case Two=2; function lab($a=0){return ['lab',$this->name,$a];} static function sm($a=0){return ['sm',$a];}
 function g($k){ switch($k){ case 1: return self::lab(...); case 2: return static::lab(...); case 3: return self::sm(...); case 4: return $this->lab(...); case 5: return Closure::fromCallable([self::class,'lab']); case 6: return Closure::fromCallable('E::sm'); case 7: return Closure::fromCallable([self::class,'from']); case 8: return Closure::fromCallable('E::tryFrom');} } }
class D{ public static $keep=[]; public $nm; function __construct($n){$this->nm=$n; self::$keep['c'.$n]=self::m(...); self::$keep['s'.$n]=static::m(...);} function m($a=0){return ['D::m',$this->nm,$a];}
 function __destruct(){ echo "[dtor ",json_encode([st(self::m(...)), (static::m(...))(9)]),"] "; } }
class X{}
foreach([1,2,3,4,5,6] as $k){ foreach(['A','B','U'] as $c){ t(fn()=>st((new $c)->tg($k))); t(fn()=>(new $c)->tg($k)(1)); t(fn()=>b((new $c)->tg($k)->bindTo(new B))); t(fn()=>b((new $c)->tg($k)->bindTo(new X))); } }
t(fn()=>(new U)->ap(...)(1)); t(fn()=>U::as2(...)(1)); t(fn()=>st((new U)->ap(...)));
foreach([1,2,3,4,5,6,7,8] as $k){ t(fn()=>st(E::One->g($k))); t(fn()=>E::One->g($k)(1)); t(fn()=>b(E::One->g($k)->bindTo(E::Two))); t(fn()=>b(E::One->g($k)->bindTo(new X))); t(fn()=>b(E::One->g($k)->bindTo(null))); }
t(function(){ $d=new D(1); $r=[D::$keep['c1'](1),D::$keep['s1'](2)]; D::$keep=[]; unset($d); return $r; });
t(function(){ $d=new D(2); $f=D::$keep['c2']; D::$keep=[]; $g=$f->bindTo(new D(3)); D::$keep=[]; return [$g(4)]; });
