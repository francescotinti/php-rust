<?php
set_error_handler(function($no,$s){echo "[E$no:$s]";return true;});
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",x($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function x($v){ if($v instanceof Closure) return 'Closure'; if($v instanceof UnitEnum) return 'enum:'.$v->name; if(is_object($v)) return 'obj:'.get_class($v); if(is_array($v)) return '['.implode(',',array_map(fn($k,$w)=>(is_int($k)?'':$k.'=>').x($w),array_keys($v),$v)).']'; return var_export($v,true);}
function nm($c){ $n=null; is_callable($c,false,$n); $r=new ReflectionFunction($c); $t=$r->getClosureThis(); $s=$r->getClosureScopeClass(); $cc=$r->getClosureCalledClass(); return [$n,$r->getName(),$t?get_class($t):null,$s?$s->name:null,$cc?$cc->name:null,$r->isStatic()];}

class I{ function m($a=1){return [__METHOD__,$a];} static function s($a=1){return [__METHOD__,static::class,$a];} private function p(){return 1;}
 function __call($n,$a){return [$n,$a];} static function __callStatic($n,$a){return [$n,$a];}
 function gp(){return $this->p(...);} function gn(){return $this->nope(...);} static function gsn(){return static::nope(...);} function gs(){return static::s(...);} function gss(){return self::s(...);} }
class J extends I{}
$i=new I; $j=new J;
t(fn()=>$i->m(...)==$i->m(...));
t(fn()=>$i->m(...)===$i->m(...));
t(function()use($i){$c=$i->m(...);return [$c==$c,$c===$c,$c==clone $c,$c===clone $c];});
t(fn()=>$i->m(...)==$j->m(...));
t(fn()=>I::s(...)==I::s(...));
t(fn()=>I::s(...)==J::s(...));
t(fn()=>$i->gp()==$i->gp());
t(fn()=>$i->gn()==$i->gn());
t(fn()=>$i->gn()==$i->nope(...));
t(fn()=>I::gsn()==I::gsn());
t(fn()=>I::gsn()==J::gsn());
t(fn()=>$i->gs()==$i->gss());
t(fn()=>$i->nope(...)==$i->nope2(...));
t(fn()=>Closure::fromCallable([$i,'m'])==$i->m(...));
t(fn()=>Closure::fromCallable([$i,'nope'])==$i->nope(...));
t(fn()=>Closure::fromCallable('I::s')==I::s(...));
t(fn()=>(clone $i->m(...))(5));
t(fn()=>(clone $i->gp())());
t(fn()=>(clone $i->gn())(5));
t(fn()=>(clone I::gsn())(5));
t(fn()=>(clone J::gsn())(...['a'=>5]));
t(fn()=>nm(clone $j->gs()));
t(fn()=>nm(clone $j->gss()));
t(fn()=>nm(clone $i->gn()));
t(fn()=>nm(clone J::gsn()));
t(fn()=>serialize($i->m(...)));
t(fn()=>serialize([I::s(...)]));
t(fn()=>var_export($i->m(...),true));
t(fn()=>var_export(I::gsn(),true));
t(fn()=>json_encode($i->m(...)));
t(fn()=>(array)$i->gn());
t(fn()=>get_object_vars($i->gp()));
t(fn()=>count([spl_object_id($a=$i->m(...))=>1, spl_object_id($b=$i->m(...))=>2]));
t(fn()=>$i->m(...) instanceof Closure);
t(fn()=>(string)is_callable($i->gp()));
t(fn()=>(new ReflectionFunction($i->gp()))->getNumberOfParameters());
t(fn()=>(new ReflectionFunction($i->m(...)))->getNumberOfParameters());
t(fn()=>array_map(fn($p)=>$p->name,(new ReflectionFunction($i->m(...)))->getParameters()));
t(fn()=>array_map(fn($p)=>$p->name,(new ReflectionFunction(I::s(...)))->getParameters()));
t(fn()=>(new ReflectionFunction($i->m(...)))->invoke(9));
t(fn()=>(new ReflectionFunction($j->gs()))->invoke(9));
t(fn()=>(new ReflectionFunction($i->gn()))->invoke(9));
t(fn()=>(new ReflectionFunction($i->gn()))->invokeArgs([9,8]));
t(fn()=>($i->m(...))->__invoke(4));
t(fn()=>($j->gs())->__invoke(4));
t(fn()=>($i->gn())->__invoke(4));
t(fn()=>(J::gsn())->__invoke(4));
t(fn()=>call_user_func([$i->m(...),'__invoke'],4));
t(fn()=>call_user_func([$j->gs(),'__invoke'],4));
t(fn()=>call_user_func_array([$i->gn(),'__invoke'],[4,5]));
t(fn()=>call_user_func_array([$j->gs(),'__invoke'],['a'=>4]));
t(fn()=>call_user_func_array([$i->m(...),'call'],[new J,4]));
t(fn()=>($i->m(...))->call(new J,4));
t(fn()=>($j->gs())->call(new J,4));
t(fn()=>($i->gp())->call(new J));
t(fn()=>($i->gn())->call(new J,3));
t(fn()=>(J::gsn())->call(new J,3));
t(fn()=>(function(){return get_class($this);})->call($i));
t(fn()=>(static function(){return 1;})->call($i));
