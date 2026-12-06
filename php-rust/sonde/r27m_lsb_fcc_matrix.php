<?php
function t($l,callable $f){echo "$l: ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class B{
 static function w($a=1){return [static::class,self::class,__METHOD__,func_get_args()];}
 function i($a=1){return [static::class,get_class($this),__METHOD__,func_get_args()];}
 private static function p($a=1){return ['B::p',static::class,$a];}
 protected static function q($a=1){return ['B::q',static::class,$a];}
 static function sW(...$x){$f=static::w(...);return $f(...$x);}
 static function sP(...$x){$f=static::p(...);return $f(...$x);}
 static function sQ(...$x){$f=static::q(...);return $f(...$x);}
 function iW(...$x){$f=static::w(...);return $f(...$x);}
 function iI(...$x){$f=static::i(...);return $f(...$x);}
 static function sI(...$x){$f=static::i(...);return $f(...$x);}
 static function sClo(...$x){$g=function() use($x){$f=static::w(...);return $f(...$x);};return $g();}
 static function sArrow(...$x){$g=fn()=>(static::w(...))(...$x);return $g();}
 static function sRet(){return static::w(...);}
 function iRet(){return static::i(...);}
 static function sName(){$f=static::w(...);$r=new ReflectionFunction($f);return [$r->getName(),$r->getClosureScopeClass()?->getName(),$r->getClosureCalledClass()?->getName()];}
 static function sSelf(...$x){$f=self::w(...);return $f(...$x);}
 static function sDyn($m,...$x){$f=static::$m(...);return $f(...$x);}
 static function sMissing(){$f=static::nope(...);return $f();}
 static function fwd(...$x){return static::sW(...$x);}
}
class D extends B{
 static function w($x=1,$y=2){return [static::class,self::class,__METHOD__,func_get_args()];}
 function i($x=1,$y=2){return [static::class,get_class($this),__METHOD__,func_get_args()];}
 protected static function q($a=1){return ['D::q',static::class,$a];}
 static function viaParent(...$x){return parent::sW(...$x);}
}
class E extends D{ private static function p($a=1){return ['E::p',$a];} static function __callStatic($n,$a){return ['E::__callStatic',$n,$a];} }
foreach(['B','D','E'] as $c){
 foreach([[],[7],[7,8],['y'=>5],['x'=>5],['a'=>5],[7,'y'=>8],['zz'=>1]] as $k=>$args){
  foreach(['sW','sP','sQ','sClo','sArrow','sSelf','fwd','sI'] as $m) t("$c::$m#$k", fn()=>$c::$m(...$args));
  foreach(['iW','iI'] as $m) t("$c->$m#$k", fn()=>(new $c)->$m(...$args));
  t("$c::sDyn(w)#$k", fn()=>$c::sDyn('w',...$args));
 }
 t("$c::sRet", fn()=>($c::sRet())(3));
 t("$c iRet", fn()=>((new $c)->iRet())(3));
 t("$c::sName", fn()=>$c::sName());
 t("$c::sMissing", fn()=>$c::sMissing());
}
t("D::viaParent", fn()=>D::viaParent(...['y'=>5]));
t("E::viaParent", fn()=>E::viaParent(9));
class F extends B{ private static function p($a=1){return ['F::p',$a];} }
class G extends B{ private function j($q=1){return 'G::j';} function __call($n,$a){return ['G::__call',$n,$a];} static function __callStatic($n,$a){return ['G::__callStatic',$n,$a];} }
foreach([[],[7],['y'=>5],['a'=>5]] as $k=>$args){ t("F::sP#$k", fn()=>F::sP(...$args)); t("G->iI#$k", fn()=>(new G)->iI(...$args)); t("G j#$k", fn()=>(Closure::fromCallable([new G,'j']))(...$args)); t("G::sP#$k", fn()=>G::sP(...$args)); t("G::sW#$k", fn()=>G::sW(...$args)); }
t("fc E", fn()=>(Closure::fromCallable('E::p'))(1,2));
t("fc G", fn()=>(Closure::fromCallable([new G,'j']))(1,2));
t("fc G named", fn()=>(Closure::fromCallable([new G,'j']))(...['q'=>1]));
t("ic E", fn()=>is_callable('E::p'));
