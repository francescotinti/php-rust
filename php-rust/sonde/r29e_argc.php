<?php
set_error_handler(function($no,$s){echo "[E$no:$s]";return true;});
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",x($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function x($v){ if($v instanceof Closure) return 'Closure'; if($v instanceof UnitEnum) return 'enum:'.$v->name; if(is_object($v)) return 'obj:'.get_class($v); if(is_array($v)) return '['.implode(',',array_map(fn($k,$w)=>(is_int($k)?'':$k.'=>').x($w),array_keys($v),$v)).']'; return var_export($v,true);}
function nm($c){ $n=null; is_callable($c,false,$n); $r=new ReflectionFunction($c); $t=$r->getClosureThis(); $s=$r->getClosureScopeClass(); $cc=$r->getClosureCalledClass(); return [$n,$r->getName(),$t?get_class($t):null,$s?$s->name:null,$cc?$cc->name:null,$r->isStatic()];}

class Q{ static function s($a=1){return ['s',$a];} function m($a=1){return ['m',$a];} function __call($n,$a){return [$n,$a];} static function __callStatic($n,$a){return [$n,$a];} static function fromCallable($x=1,$y=2){return ['Q::fromCallable',$x,$y];} }
class QC extends Q{}
function fromCallable(...$a){return ['fn',$a];}
$q=new Q; $e=[]; $one=['Q::s']; $two=['Q::s',true]; $three=['Q::s',1,2];
t(fn()=>x(Closure::fromCallable()));
t(fn()=>x(Closure::fromCallable('Q::s','x')));
t(fn()=>x(Closure::fromCallable('Q::s',true)));
t(fn()=>x(Closure::fromCallable('Q::s',false)));
t(fn()=>x(Closure::fromCallable('Q::s',1,2)));
t(fn()=>x(Closure::fromCallable(...$e)));
t(fn()=>x(Closure::fromCallable(...$one)));
t(fn()=>x(Closure::fromCallable(...$two)));
t(fn()=>x(Closure::fromCallable(...$three)));
t(fn()=>x(Closure::fromCallable('nope',2)));
t(fn()=>x(Closure::fromCallable([$q,'zz'],true)));
t(fn()=>x(Closure::fromCallable(callback:'Q::s')));
t(fn()=>x(Closure::fromCallable(cb:'Q::s')));
t(fn()=>x(Closure::fromCallable('Q::s',callback:'Q::s')));
t(fn()=>x(Closure::fromCallable(...['callback'=>'Q::s'])));
t(fn()=>x(Closure::fromCallable(...['callback'=>'Q::s','x'=>1])));
t(fn()=>x(Closure::fromCallable(...['Q::s'],...['x'=>1])));
t(fn()=>x(\Closure::fromCallable('Q::s',2)));
t(fn()=>x(closure::FROMCALLABLE('Q::s')));
t(fn()=>x(closure::FROMCALLABLE('Q::s',3)));
t(function(){$c='Closure';return x($c::fromCallable('Q::s',3));});
t(function(){$c='Closure';return x($c::fromCallable('Q::s'));});
t(function(){$c='Closure';$m='fromCallable';return x($c::$m('Q::s'));});
t(function(){$c='Closure';$m='fromCallable';return x($c::$m('Q::s',1));});
t(function(){$m='fromCallable';return x(Closure::$m());});
t(function(){$m="fromCallable\0";return x(Closure::$m('Q::s'));});
t(function(){$m="fromCallable\0Q";return x(Closure::$m(['QC','nope']));});
t(function(){$m="fromCallable\0Q";return x(call_user_func(['Closure',$m],'Q::s'));});
t(function(){$m="fromCallable\0";return x(call_user_func("Closure::$m",'Q::s',1,2));});
t(function(){$m="fromCallable\0";return (call_user_func("Closure::$m",[new Q,'zz']))(...['a'=>1]);});
t(function(){$m="fromCallable\0";return (Closure::$m([new Q,'zz']))(...['a'=>1]);});
t(function(){$m="fromCallable";return (Closure::$m([new Q,'zz']))(...['a'=>1]);});
t(function(){$m="fromCallable\0";return ((new ReflectionMethod('Closure',$m))->invoke(null,[new Q,'zz']))(...['a'=>1]);});
t(fn()=>x(call_user_func('Closure::fromCallable')));
t(fn()=>x(call_user_func('Closure::fromCallable','Q::s',1)));
t(fn()=>x(call_user_func_array(['Closure','fromCallable'],['Q::s',1,2])));
t(fn()=>x(array_map('Closure::fromCallable',['Q::s'],[1])));
t(fn()=>x((new ReflectionMethod('Closure','fromCallable'))->invoke(null,'Q::s')));
t(fn()=>x((new ReflectionMethod('Closure','fromCallable'))->invoke(null,'Q::s',2)));
t(fn()=>Q::fromCallable(5,6));
t(fn()=>Q::fromCallable());
t(fn()=>Q::fromCallable(5,6,7));
t(fn()=>fromCallable(5,6,7));
t(fn()=>x(Closure::bind()));
t(fn()=>x(Closure::bind(fn()=>1)));
t(fn()=>x(Closure::bind(fn()=>1,null,null,4)));
t(fn()=>x((fn()=>1)->bindTo()));
t(fn()=>x((fn()=>1)->bindTo(null,null,3)));
t(fn()=>x((fn()=>1)->call()));
t(fn()=>x(Closure::nope()));
t(fn()=>x(Closure::fromCallable(new Q)));
t(fn()=>x(Closure::fromCallable(5)));
t(fn()=>x(Closure::fromCallable(null)));
t(fn()=>x(Closure::fromCallable(['Q'])));
t(fn()=>x(Closure::fromCallable(['Q','s','x'])));
t(fn()=>x(Closure::fromCallable(['Q','s',"\0Q"])));
t(fn()=>x(Closure::fromCallable([1=>'Q',2=>'s'])));
t(fn()=>x(Closure::fromCallable(['a'=>'Q','b'=>'s'])));
