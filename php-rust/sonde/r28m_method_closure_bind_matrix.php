<?php
function t($l,callable $f){echo "$l: ";try{$r=@$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function nm($f){ is_callable($f,false,$n); $r=new ReflectionFunction($f); return [$n,$r->getName(),$r->isStatic(),$r->getClosureScopeClass()?->getName(),$r->getClosureCalledClass()?->getName(),is_object($r->getClosureThis())]; }
class A{
 private function pm($pa=0){return ['A::pm',static::class,$pa];}
 private static function ps($pa=0){return ['A::ps',static::class,$pa];}
 protected function om($pa=0){return ['A::om',static::class,$pa];}
 public function um($pa=0){return ['A::um',static::class,$pa];}
 public static function us($pa=0){return ['A::us',static::class,$pa];}
 function mk($m,$how){ switch($how){ case 'fcc': return $this->$m(...); case 'fc': return Closure::fromCallable([$this,$m]); case 'st': return static::$m(...); case 'se': return self::$m(...); case 'fcs': return Closure::fromCallable([static::class,$m]); case 'str': return Closure::fromCallable(static::class.'::'.$m); } }
}
class B extends A{
 public function pm($pb=0){return ['B::pm',static::class,$pb];}
 public static function ps($pb=0){return ['B::ps',static::class,$pb];}
 protected function om($pb=0){return ['B::om',static::class,$pb];}
 public function um($pb=0){return ['B::um',static::class,$pb];}
}
class C extends B{
 public function pm($pc=0){return ['C::pm',static::class,$pc];}
 public static function us($pc=0){return ['C::us',static::class,$pc];}
}
class X{}
foreach(['A','B','C'] as $c) foreach(['pm','ps','om','um','us'] as $m) foreach(['fcc','fc','st','se','fcs','str'] as $how){
 $L="$c.$m.$how";
 t("$L mk", function() use($c,$m,$how){ return nm((new $c)->mk($m,$how)); });
 foreach([[5],['pa'=>5],['pb'=>5],['pc'=>5],[5,6]] as $k=>$args) t("$L call$k", fn()=>((new $c)->mk($m,$how))(...$args));
 t("$L cufa", fn()=>call_user_func_array((new $c)->mk($m,$how),['pa'=>7]));
 t("$L bindTo obj", function() use($c,$m,$how){ $g=(new $c)->mk($m,$how)->bindTo(new C); return $g===null?'NULL':$g(1); });
 t("$L bindTo null", function() use($c,$m,$how){ $g=(new $c)->mk($m,$how)->bindTo(null); return $g===null?'NULL':$g(1); });
 t("$L bind scope", function() use($c,$m,$how){ $g=Closure::bind((new $c)->mk($m,$how),null,'X'); return $g===null?'NULL':$g(1); });
 t("$L call", function() use($c,$m,$how){ return (new $c)->mk($m,$how)->call(new C,1); });
 t("$L map", fn()=>array_map((new $c)->mk($m,$how),[1]));
}