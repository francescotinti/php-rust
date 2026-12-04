<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function st($o){return d(get_mangled_object_vars($o));}

function f1(float|string $a){return d($a);}
function f3(float|string $a,float|string $b="b"){return d($a,$b);}
class NA{function __construct(public float|string $a="a"){} function m(float|string $a){return d($a);} static function s(float|string $a){return d($a);}
 function __invoke(float|string $a){return d($a);}}
function tr5($f){try{return $f();}catch(Throwable $e){return get_class($e).":".preg_replace('/, called in.*/','',$e->getMessage());}}
t(fn()=>tr5(fn()=>call_user_func_array('f1',[5,'x'=>1])));
t(fn()=>tr5(fn()=>call_user_func_array('f1',["s",'x'=>1])));
t(fn()=>tr5(fn()=>call_user_func_array('f1',['a'=>5,'x'=>1])));
t(fn()=>tr5(fn()=>call_user_func_array('f1',['x'=>1,'a'=>5])));
t(fn()=>tr5(fn()=>call_user_func_array('f1',[5,'a'=>6])));
t(fn()=>tr5(fn()=>call_user_func_array('f1',["s",'a'=>"t"])));
t(fn()=>tr5(fn()=>call_user_func('f1',5,x:1)));
t(fn()=>tr5(fn()=>call_user_func('f1',"s",x:1)));
t(fn()=>tr5(fn()=>call_user_func_array([new NA,'m'],[5,'x'=>1])));
t(fn()=>tr5(fn()=>call_user_func_array([new NA,'m'],["s",'x'=>1])));
t(fn()=>tr5(fn()=>call_user_func_array('NA::s',[5,'x'=>1])));
t(fn()=>tr5(fn()=>call_user_func_array(new NA,[5,'x'=>1])));
t(fn()=>tr5(fn()=>call_user_func_array(fn(float|string $a)=>d($a),[5,'x'=>1])));
t(fn()=>tr5(fn()=>call_user_func_array(fn(float|string $a)=>d($a),["s",'x'=>1])));
t(fn()=>tr5(fn()=>f1(...[5,'x'=>1])));
t(fn()=>tr5(fn()=>f1(...["s",'x'=>1])));
t(fn()=>tr5(fn()=>(new NA)->m(...[5,'x'=>1])));
t(fn()=>tr5(fn()=>NA::s(...[5,'x'=>1])));
t(fn()=>tr5(function(){$o=new NA(...[5,'x'=>1]);return d($o->a);}));
t(fn()=>tr5(function(){$o=new NA(...["s",'x'=>1]);return d($o->a);}));
t(fn()=>tr5(function(){$f='f1';return $f(...[5,'x'=>1]);}));
t(fn()=>tr5(function(){$f=f1(...);return $f(...[5,'x'=>1]);}));
t(fn()=>tr5(fn()=>(new ReflectionFunction('f1'))->invokeArgs([5,'x'=>1])));
t(fn()=>tr5(fn()=>(new ReflectionFunction('f1'))->invokeArgs(["s",'x'=>1])));
t(fn()=>tr5(fn()=>(new ReflectionMethod('NA','m'))->invokeArgs(new NA,[5,'x'=>1])));
t(fn()=>tr5(function(){$o=(new ReflectionClass('NA'))->newInstanceArgs([5,'x'=>1]);return d($o->a);}));
t(fn()=>tr5(function(){$o=(new ReflectionClass('NA'))->newInstanceArgs(["s",'x'=>1]);return d($o->a);}));
t(fn()=>tr5(fn()=>call_user_func_array('f3',[5,'b'=>6,'x'=>1])));
t(fn()=>tr5(fn()=>call_user_func_array('f3',['b'=>5])));
t(fn()=>tr5(fn()=>call_user_func_array('f3',['b'=>"s"])));
t(fn()=>tr5(fn()=>call_user_func_array('f3',[5,6,'b'=>7])));
t(fn()=>tr5(fn()=>call_user_func_array('f3',["s","t",'b'=>"u"])));
t(fn()=>tr5(fn()=>array_map('f1',[5],['x'=>1])));
t(fn()=>tr5(fn()=>iterator_to_array((function(){yield f1(...[5,'x'=>1]);})())));
t(fn()=>tr5(function(){$c=Closure::fromCallable('f1');return $c->call(new NA,...[5,'x'=>1]);}));
t(fn()=>tr5(function(){return forward_static_call_array('f1',[5,'x'=>1]);}));
t(fn()=>tr5(function(){return forward_static_call_array('f1',["s",'x'=>1]);}));
