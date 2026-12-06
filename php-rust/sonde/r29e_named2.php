<?php
set_error_handler(function($no,$s){echo "[E$no:$s]";return true;});
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",x($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function x($v){ if($v instanceof Closure) return 'Closure'; if($v instanceof UnitEnum) return 'enum:'.$v->name; if(is_object($v)) return 'obj:'.get_class($v); if(is_array($v)) return '['.implode(',',array_map(fn($k,$w)=>(is_int($k)?'':$k.'=>').x($w),array_keys($v),$v)).']'; return var_export($v,true);}
function nm($c){ $n=null; is_callable($c,false,$n); $r=new ReflectionFunction($c); $t=$r->getClosureThis(); $s=$r->getClosureScopeClass(); $cc=$r->getClosureCalledClass(); return [$n,$r->getName(),$t?get_class($t):null,$s?$s->name:null,$cc?$cc->name:null,$r->isStatic()];}

#[Attribute] class At{}
class D{ #[\Deprecated("old")] function dm($a=1,$b=2){return ['dm',$a,$b];} #[\Deprecated] static function ds($a=1){return ['ds',$a];} #[\Deprecated] private function dp($a=1){return ['dp',$a];}
 #[At] function am($a=1,$b=2){return ['am',$a,$b];} function mk(){return [$this->dm(...),self::ds(...),static::ds(...),$this->dp(...),$this->am(...)];} function __call($n,$a){return ['call',$n,$a];} }
#[\Deprecated("fn")] function df($a=1,$b=2){return ['df',$a,$b];}
class V{ function v(int ...$n){return $n;} function r(&$a,$b=1){$a='w';return $b;} function ty(int|float $a, float|string $b='b'){return [$a,$b];} static function sv($a,...$r){return [$a,$r];} }
t(fn()=>array_map(fn($c)=>$c(...['a'=>5]),(new D)->mk()));
t(fn()=>array_map(fn($c)=>call_user_func_array($c,['a'=>5]),(new D)->mk()));
t(fn()=>array_map('nm',(new D)->mk()));
t(fn()=>((new D)->dm(...))(...['b'=>1]));
t(fn()=>(D::ds(...))(1));
t(fn()=>(df(...))(...['b'=>1]));
t(fn()=>(Closure::fromCallable('df'))(...['b'=>1]));
t(fn()=>(Closure::fromCallable([new D,'dm']))(1));
t(fn()=>(Closure::fromCallable('D::ds'))(...['a'=>1]));
t(fn()=>((new D)->dm(...)->bindTo(new D))(3));
t(fn()=>array_map((new D)->dm(...),[1]));
t(fn()=>((new V)->v(...))(1,'2',...['k'=>3]));
t(fn()=>((new V)->v(...))(...['k'=>'x']));
t(fn()=>((new V)->v(...))(1,'x'));
t(fn()=>call_user_func_array((new V)->v(...),[1,'k'=>2,'j'=>'3']));
t(function(){$a=1;$c=(new V)->r(...);$r=$c($a);return [$a,$r];});
t(function(){$a=1;$c=(new V)->r(...);$r=$c($a,...['b'=>5]);return [$a,$r];});
t(function(){$a=1;$c=Closure::fromCallable([new V,'r']);$r=$c($a);return [$a,$r];});
t(function(){$a=1;$r=call_user_func_array((new V)->r(...),['a'=>&$a,'b'=>2]);return [$a,$r];});
t(function(){$a=1;$r=call_user_func_array((new V)->r(...),['b'=>2,'a'=>$a]);return [$a,$r];});
t(function(){$a=1;$r=call_user_func_array((new V)->r(...),[$a]);return [$a,$r];});
t(function(){$a=1;$args=[&$a];$r=((new V)->r(...))(...$args);return [$a,$r];});
t(fn()=>((new V)->ty(...))(...['b'=>5,'a'=>'1.5']));
t(fn()=>((new V)->ty(...))('x'));
t(fn()=>((new V)->ty(...))(...['a'=>'7']));
t(fn()=>(V::sv(...))(...['r'=>1,'a'=>2]));
t(fn()=>(V::sv(...))(1,2,...['a'=>2]));
t(fn()=>(V::sv(...))(...['x'=>1]));
t(fn()=>(V::sv(...))(...['a'=>1],...[2,3]));
t(fn()=>(V::sv(...))(...['x'=>1,2]));
t(fn()=>(V::sv(...))(...['a'=>1,'a2'=>2],...['a2'=>3]));
t(fn()=>((new V)->v(...))(...[1],...['q'=>2],...[3]));
t(fn()=>((new D)->zz(...))(...['q'=>2],...[3]));
t(fn()=>((new D)->zz(...))(...['q'=>2,3]));
t(fn()=>(Closure::fromCallable([new D,'zz']))(...[1,2]));
t(fn()=>(Closure::fromCallable([new D,'zz']))(...['q'=>2]));
t(fn()=>call_user_func_array(Closure::fromCallable([new D,'zz']),['q'=>2]));
t(fn()=>call_user_func_array((new D)->zz(...),['q'=>2,3]));
t(fn()=>(new ReflectionFunction((new D)->zz(...)))->invoke(...['q'=>2]));
t(fn()=>iterator_to_array((function(){ $c=(new V)->v(...); yield from $c(1,2); })()));
t(function(){$c=(new V)->v(...); $f=fn(...$a)=>$c(...$a); return $f(1,...['k'=>2]);});
t(function(){ $o=new V; $c=$o->v(...); unset($o); gc_collect_cycles(); return $c(4); });
t(function(){ $c=(function(){return $this->v(...);})->call(new V); return $c(...['z'=>1]); });
t(function(){ $c=(fn()=>V::sv(...))->bindTo(null,V::class)(); return $c(...['a'=>1]); });
t(function(){ $c=Closure::bind(fn()=>$this->dp(...),new D,D::class)(); return $c(...['a'=>1]); });
t(function(){ $c=Closure::bind(fn()=>$this->dp(...),new D,V::class)(); return $c(...['a'=>1]); });
t(function(){ $c=Closure::bind(fn()=>Closure::fromCallable([$this,'dp']),new D,null)(); return $c(...['a'=>1]); });
