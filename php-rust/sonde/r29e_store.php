<?php
set_error_handler(function($no,$s){echo "[E$no:$s]";return true;});
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",x($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function x($v){ if($v instanceof Closure) return 'Closure'; if($v instanceof UnitEnum) return 'enum:'.$v->name; if(is_object($v)) return 'obj:'.get_class($v); if(is_array($v)) return '['.implode(',',array_map(fn($k,$w)=>(is_int($k)?'':$k.'=>').x($w),array_keys($v),$v)).']'; return var_export($v,true);}
function nm($c){ $n=null; is_callable($c,false,$n); $r=new ReflectionFunction($c); $t=$r->getClosureThis(); $s=$r->getClosureScopeClass(); $cc=$r->getClosureCalledClass(); return [$n,$r->getName(),$t?get_class($t):null,$s?$s->name:null,$cc?$cc->name:null,$r->isStatic()];}

class A{ public $id='a';
 private function pv($a=1,$b=2){return [__METHOD__,static::class,get_class($this),$a,$b];}
 protected function pt($a=1,$b=2){return [__METHOD__,static::class,get_class($this),$a,$b];}
 public function pu($a=1,$b=2){return [__METHOD__,static::class,get_class($this),$a,$b];}
 public static function st($a=1,$b=2){return [__METHOD__,static::class,$a,$b];}
 private static function pst($a=1,$b=2){return [__METHOD__,static::class,$a,$b];}
 function mk($w){ switch($w){case 'pv':return $this->pv(...);case 'pt':return $this->pt(...);case 'pu':return $this->pu(...);case 'st':return static::st(...);case 'sst':return self::st(...);case 'pst':return self::pst(...);case 'spst':return static::pst(...);
   case 'fpv':return Closure::fromCallable([$this,'pv']);case 'fpt':return Closure::fromCallable([$this,'pt']);case 'fst':return Closure::fromCallable('static::st');case 'fpst':return Closure::fromCallable([static::class,'pst']);case 'apst':return Closure::fromCallable('A::pst');} }
 static function smk($w){ switch($w){case 'st':return static::st(...);case 'pst':return static::pst(...);case 'sst':return self::st(...);} }
}
class B extends A{ public $id='b'; public function pu($a=10,$b=20){return [__METHOD__,static::class,$a,$b];} public static function st($a=10,$b=20){return [__METHOD__,static::class,$a,$b];} }
class U{ static $keep=[]; static function run($c,...$a){return $c(...$a);} function irun($c,...$a){return $c(...$a);} static function cufa($c,$a){return call_user_func_array($c,$a);} }
$W=['pv','pt','pu','st','sst','pst','spst','fpv','fpt','fpst','apst'];
foreach([new A,new B] as $o) foreach($W as $w){ U::$keep[get_class($o).$w]=null;
 t(function()use($o,$w){$c=$o->mk($w); U::$keep[get_class($o).$w]=$c; return nm($c);});
 t(fn()=>U::run(U::$keep[get_class($o).$w],7));
 t(fn()=>(new U)->irun(U::$keep[get_class($o).$w],b:8));
 t(fn()=>U::cufa(U::$keep[get_class($o).$w],['b'=>9,'a'=>3]));
 t(fn()=>array_map(U::$keep[get_class($o).$w],[1],[2]));
 t(fn()=>U::cufa(U::$keep[get_class($o).$w],['zz'=>9]));
}
foreach(['A','B'] as $k) foreach(['st','pst','sst'] as $w){
 t(fn()=>nm($k::smk($w)));
 t(fn()=>U::run($k::smk($w),5));
 t(fn()=>U::cufa($k::smk($w),['b'=>5]));
 t(fn()=>($k::smk($w))(...['a'=>4],...['b'=>5]));
}
