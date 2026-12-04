<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function st($o){return d(get_mangled_object_vars($o));}

function g1(float|string $a,float|string ...$r){return d($a,$r);} function g2(float|string $a,float|string $b){return d($a,$b);}
function g3(float|string &$a,$b=0){$r=d($a);return $r;} function g4(float|string $a,int $b=0){return d($a,$b);}
class SP{function __construct(public float|string $a,public float|string $b="b"){} function m(float|string $a,float|string $b="b"){return d($a,$b);} static function s(float|string $a){return d($a);}
 function __call($n,$args){return "call:".d($args);}}
function tr6($f){try{return $f();}catch(Throwable $e){return get_class($e).":".preg_replace('/, called in.*/','',$e->getMessage());}}
t(fn()=>tr6(fn()=>call_user_func_array('g1',[5,'x'=>6])));
t(fn()=>tr6(fn()=>call_user_func_array('g1',["s",'x'=>"t"])));
t(fn()=>tr6(fn()=>g1(...[5,'x'=>6])));
t(fn()=>tr6(fn()=>g1(5,x:6)));
t(fn()=>tr6(fn()=>call_user_func_array('g2',['b'=>5,'a'=>6])));
t(fn()=>tr6(fn()=>call_user_func_array('g2',['b'=>"s",'a'=>"t"])));
t(fn()=>tr6(fn()=>g2(...['b'=>5,'a'=>6])));
t(fn()=>tr6(fn()=>g2(b:5,a:6)));
t(fn()=>tr6(function(){$f='g2';return $f(...['b'=>5,'a'=>6]);}));
t(fn()=>tr6(function(){$f='g2';return $f(...['b'=>"s",'a'=>"t"]);}));
t(fn()=>tr6(function(){$f=g2(...);return $f(...['b'=>5,'a'=>6]);}));
t(fn()=>tr6(function(){$f=fn(float|string $a,float|string $b)=>d($a,$b);return $f(...['b'=>5,'a'=>6]);}));
t(fn()=>tr6(function(){$f=fn(float|string $a,float|string $b)=>d($a,$b);return $f(...['b'=>"s",'a'=>"t"]);}));
t(fn()=>tr6(fn()=>call_user_func_array('g2',[5])));
t(fn()=>tr6(fn()=>call_user_func_array('g2',['a'=>5])));
t(fn()=>tr6(fn()=>call_user_func_array('g2',['a'=>"s"])));
t(fn()=>tr6(fn()=>call_user_func_array('g4',[5,'b'=>"x"])));
t(fn()=>tr6(fn()=>call_user_func_array('g4',['b'=>1,'a'=>5])));
t(fn()=>tr6(fn()=>call_user_func_array([new SP(1.0),'m'],['b'=>5,'a'=>6])));
t(fn()=>tr6(fn()=>call_user_func_array([new SP(1.0),'m'],['b'=>"s",'a'=>"t"])));
t(fn()=>tr6(fn()=>(new SP(1.0))->m(...['b'=>5,'a'=>6])));
t(fn()=>tr6(fn()=>(new SP(1.0))->m(...['b'=>5,'zz'=>6])));
t(fn()=>tr6(fn()=>(new SP(1.0))->m(...['b'=>"s",'zz'=>"t"])));
t(fn()=>tr6(function(){$m='m';return (new SP(1.0))->$m(...['b'=>5,'zz'=>6]);}));
t(fn()=>tr6(function(){$o=new SP(...['b'=>5,'a'=>6]);return d($o->a,$o->b);}));
t(fn()=>tr6(function(){$o=new SP(...['b'=>5,'zz'=>6]);return d($o->a,$o->b);}));
t(fn()=>tr6(function(){$c='SP';$o=new $c(...['b'=>5,'zz'=>6]);return d($o->a,$o->b);}));
t(fn()=>tr6(function(){$c='SP';$o=new $c(...['b'=>"s",'zz'=>"t"]);return d($o->a,$o->b);}));
t(fn()=>tr6(fn()=>SP::s(...['zz'=>5])));
t(fn()=>tr6(fn()=>SP::s(...['zz'=>"s"])));
t(fn()=>tr6(fn()=>call_user_func_array('SP::s',['zz'=>5])));
t(fn()=>tr6(fn()=>call_user_func_array([new SP(1.0),'nope'],[5,'x'=>6])));
t(fn()=>tr6(function(){$v=5;try{$r=call_user_func_array('g3',[&$v,'zz'=>1]);}catch(Throwable $e){return get_class($e)."|".d($v);}return $r."|".d($v);}));
t(fn()=>tr6(fn()=>array_map(fn(float|string $a)=>d($a),['k'=>5])));
