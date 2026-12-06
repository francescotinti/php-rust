<?php
function x($v){return is_float($v)?'f('.var_export($v,true).')':(is_object($v)?get_class($v):(is_array($v)?'['.implode(',',array_map(fn($k,$e)=>(is_int($k)?'':$k.'=>').x($e),array_keys($v),$v)).']':var_export($v,true)));}
function tr($e){return implode(' < ',array_map(fn($f)=>(isset($f['class'])?$f['class'].$f['type']:'').$f['function'].'@'.($f['line']??'-').'('.(isset($f['args'])?implode(',',array_map('x',$f['args'])):'').')',array_slice($e->getTrace(),0,-2)));}
function t($f){static $n=0;$n++;echo "#$n ";try{$r=x($f());}catch(Throwable $e){$r=get_class($e).': '.$e->getMessage().' L'.$e->getLine().' '.basename($e->getFile()).' T['.tr($e).']';}echo $r,"\n";}

function f($a,$b=2,...$r){return [$a,$b,$r];}
class K{public $z; function __construct($a=1,$b=2,...$r){$this->z=[$a,$b,$r];} function m($a,$b=2,...$r){return [$a,$b,$r];} static function s($a=0,...$r){return [$a,$r];} function __invoke($a=0,...$r){return [$a,$r];}}
t(fn()=>(new ReflectionFunction('f'))->invoke(b:5,a:1));
t(fn()=>(new ReflectionFunction('f'))->invoke(1,b:5));
t(fn()=>(new ReflectionFunction('f'))->invoke(1,k:5));
t(fn()=>(new ReflectionFunction('f'))->invoke(a:1,k:5,j:6));
t(fn()=>(new ReflectionFunction('f'))->invokeArgs([1,'k'=>5]));
t(fn()=>(new ReflectionMethod('K','m'))->invoke(new K,b:5,a:1));
t(fn()=>(new ReflectionMethod('K','m'))->invoke(new K,1,k:5));
t(fn()=>(new ReflectionMethod('K','s'))->invoke(null,k:5));
t(fn()=>(new ReflectionClass('K'))->newInstance(b:5)->z);
t(fn()=>(new ReflectionClass('K'))->newInstance(1,k:5)->z);
t(fn()=>(new ReflectionClass('K'))->newInstance(k:5,j:6)->z);
t(fn()=>(new ReflectionClass('K'))->newInstanceArgs(['k'=>5,'a'=>6])->z);
t(function(){$c=f(...);return $c->__invoke(b:5,a:1);});
t(function(){$c=f(...);return $c->__invoke(1,k:5);});
t(function(){$c=fn(...$r)=>$r;return $c->__invoke(k:5,j:6);});
t(function(){$c=fn(...$r)=>[func_num_args(),func_get_args(),$r];return $c(...['k'=>5,'j'=>6]);});
t(function(){$c=fn($a=1,...$r)=>[func_num_args(),func_get_args(),$r];return $c(...['k'=>5]);});
t(fn()=>(new K)->__invoke(k:1));
t(fn()=>(new K)(...['k'=>1]));
t(fn()=>call_user_func(...['f','b'=>3,'a'=>1]));
t(fn()=>call_user_func(...[new K,'k'=>3]));
t(fn()=>call_user_func_array('call_user_func',['f','k'=>3,'a'=>1]));
t(fn()=>(new ArrayObject(array:[1,2]))->count());
t(fn()=>(new ArrayObject(...['array'=>[1,2]]))->count());
t(fn()=>(new ArrayIterator(array:[1,2],flags:0))->count());
t(fn()=>(new Exception(code:5,message:'m'))->getCode());
t(fn()=>(new Exception(...['code'=>5,'message'=>'m']))->getMessage());
t(fn()=>(new ErrorException(severity:2,message:'m'))->getSeverity());
t(fn()=>(new DateTime(datetime:'2020-01-02',timezone:new DateTimeZone('UTC')))->format('Y'));
t(fn()=>(new SplFixedArray(size:3))->getSize());
t(fn()=>(new SplObjectStorage)->count());
t(fn()=>iterator_to_array(new LimitIterator(new ArrayIterator([1,2,3]),limit:1,offset:1),false));
t(fn()=>iterator_to_array(iterator:new ArrayIterator(['a'=>1]),preserve_keys:false));
t(fn()=>array_map(array:[1,2],callback:fn($x)=>$x*2));
t(fn()=>json_encode(value:[1],flags:JSON_PRETTY_PRINT));
t(fn()=>sprintf('%s %s',...['values'=>1]));
t(fn()=>max(...['a'=>1,'b'=>3]));
t(fn()=>array_merge(...['a'=>[1],'b'=>[2]]));
t(fn()=>compact(...['x'=>'y']));
