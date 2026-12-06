<?php
set_error_handler(function($no,$s){echo "[E$no:$s]";return true;});
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",x($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function x($v){ if($v instanceof Closure) return 'Closure'; if($v instanceof UnitEnum) return 'enum:'.$v->name; if(is_object($v)) return 'obj:'.get_class($v); if(is_array($v)) return '['.implode(',',array_map(fn($k,$w)=>(is_int($k)?'':$k.'=>').x($w),array_keys($v),$v)).']'; return var_export($v,true);}
function nm($c){ $n=null; is_callable($c,false,$n); $r=new ReflectionFunction($c); $t=$r->getClosureThis(); $s=$r->getClosureScopeClass(); $cc=$r->getClosureCalledClass(); return [$n,$r->getName(),$t?get_class($t):null,$s?$s->name:null,$cc?$cc->name:null,$r->isStatic()];}

class N{ public $v=1; function m($a=1,$b=2){return [__METHOD__,get_class($this),$a,$b];} static function s($a=1,$b=2){return [__METHOD__,static::class,$a,$b];}
 private function p($a=1){return [__METHOD__,$a];} private static function ps($a=1){return [__METHOD__,static::class,$a];}
 function __invoke($a=1,$b=2){return ['inv',$a,$b];}
 function rp(){return (new ReflectionMethod($this,'p'))->getClosure($this);} function fp(){return Closure::fromCallable($this->p(...));}
 function ff(){return Closure::fromCallable(Closure::fromCallable([$this,'p']));} function cc(){return ($this->p(...))(...);}
 function iv(){return $this(...);} function fiv(){return Closure::fromCallable($this);} }
class N2 extends N{ static function s($a=5,$b=6){return [__METHOD__,static::class,$a,$b];} }
$n=new N; $n2=new N2;
t(fn()=>nm($n->rp())); t(fn()=>($n->rp())(3)); t(fn()=>($n->rp())(...['a'=>3]));
t(fn()=>nm($n->fp())); t(fn()=>($n->fp())(...['a'=>3]));
t(fn()=>nm($n->ff())); t(fn()=>($n->ff())(...['a'=>3]));
t(fn()=>nm($n->cc())); t(fn()=>($n->cc())(...['a'=>3]));
t(fn()=>nm($n2->rp())); t(fn()=>($n2->fp())(...['a'=>3]));
t(fn()=>nm($n->iv())); t(fn()=>($n->iv())(...['b'=>3]));
t(fn()=>nm($n->fiv())); t(fn()=>($n->fiv())(...['b'=>3]));
t(fn()=>nm($n(...))); t(fn()=>($n(...))(...['b'=>3],...['a'=>4]));
t(fn()=>nm($n->__invoke(...))); t(fn()=>($n->__invoke(...))(...['b'=>3]));
t(fn()=>nm(Closure::fromCallable($n2))); t(fn()=>nm(Closure::fromCallable([$n2,'__invoke'])));
t(fn()=>nm((new ReflectionMethod('N','m'))->getClosure($n2)));
t(fn()=>((new ReflectionMethod('N','m'))->getClosure($n2))(...['b'=>7]));
t(fn()=>nm((new ReflectionMethod('N','s'))->getClosure()));
t(fn()=>nm((new ReflectionMethod('N2','s'))->getClosure()));
t(fn()=>nm((new ReflectionMethod('N','s'))->getClosure($n2)));
t(fn()=>((new ReflectionMethod('N','s'))->getClosure(null))(...['b'=>7]));
t(fn()=>((new ReflectionMethod('N2','s'))->getClosure())(...['b'=>7]));
t(fn()=>nm((new ReflectionMethod('N','ps'))->getClosure()));
t(fn()=>((new ReflectionMethod('N','ps'))->getClosure())(...['a'=>7]));
t(fn()=>((new ReflectionMethod('N','m'))->getClosure())());
t(fn()=>((new ReflectionMethod('N','m'))->getClosure(new stdClass))());
t(fn()=>nm((new ReflectionFunction($n->m(...)))->getClosure()));
t(fn()=>((new ReflectionFunction($n->m(...)))->getClosure())(...['b'=>1]));
t(fn()=>nm((new ReflectionClass('N2'))->getMethod('s')->getClosure()));
t(fn()=>nm(Closure::fromCallable(N2::s(...))));
t(fn()=>nm((N2::s(...))(...)));
t(fn()=>nm(Closure::fromCallable(Closure::fromCallable('N2::s'))));
t(fn()=>nm(Closure::fromCallable([N2::s(...),'__invoke'])));
t(fn()=>(Closure::fromCallable([N2::s(...),'__invoke']))(...['b'=>1]));
t(fn()=>nm((N2::s(...))->__invoke(...)));
t(fn()=>((N2::s(...))->__invoke(...))(1,2));
t(fn()=>nm((N2::s(...))->bindTo(...)));
t(fn()=>nm((N2::s(...))->call(...)));
t(fn()=>nm(Closure::fromCallable(...)));
t(fn()=>(Closure::fromCallable(...))('N2::s')(...['b'=>4]));
t(fn()=>(Closure::fromCallable(...))([$n,'m'])(...['b'=>4]));
t(fn()=>nm(Closure::bind(...)));
t(fn()=>array_map(Closure::fromCallable(...),['strlen','N::s']));
t(fn()=>call_user_func('Closure::fromCallable','N::s')(3));
t(fn()=>call_user_func(['Closure','fromCallable'],[$n,'m'])(3));
t(fn()=>call_user_func_array('Closure::fromCallable',['N::s','x'])(3));
t(fn()=>call_user_func_array('Closure::fromCallable',[])(3));
t(fn()=>call_user_func_array('Closure::fromCallable',['callback'=>'N::s'])(3));
t(fn()=>call_user_func_array('Closure::fromCallable',['cb'=>'N::s'])(3));
t(fn()=>nm(strlen(...)));
t(fn()=>nm(Closure::fromCallable('strlen')));
t(fn()=>nm(Closure::fromCallable(strlen(...))));
t(fn()=>(strlen(...))(...['string'=>'abc']));
t(fn()=>nm((function($q){})(...)));
t(fn()=>(new ReflectionMethod('N','fromx')));
