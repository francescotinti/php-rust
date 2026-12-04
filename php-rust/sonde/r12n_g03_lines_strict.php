<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",basename($e->getFile()),":",$e->getLine(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function j($v){return json_encode($v);}
function ia($g){return json_encode(iterator_to_array($g,false));}

function ft(int $a,float|string $b=1.0,string ...$r){return d($a,$b);}
function gt(int $a,float|string $b){yield d($a,$b);}
class L{ function __construct(public float|string $p=''){} function m(float|string $a,int $b=0){return d($a);} static function s(int $a){return $a;} }
t(fn()=>ft('x'));
t(fn()=>ft(1,[]));
t(fn()=>ft(a:'x'));
t(fn()=>ft(1,b:[]));
t(fn()=>ft(1,2,3));
t(fn()=>ft(1,2,k:3));
t(fn()=>call_user_func_array('ft',['a'=>'x']));
t(fn()=>call_user_func_array('ft',['b'=>[],'a'=>1]));
t(fn()=>call_user_func_array('ft',[1,2,'k'=>3]));
t(fn()=>call_user_func_array('ft',[1,2]));
t(fn()=>call_user_func_array('ft',['a'=>1,'b'=>2]));
t(fn()=>call_user_func('ft','x'));
t(fn()=>array_map('ft',['x']));
t(fn()=>array_map('ft',[1],[[]]));
t(fn()=>ia(gt('x',1)));
t(fn()=>ia(gt(1,[])));
t(fn()=>ia(gt(1,2)));
t(fn()=>ia(gt(b:2,a:1)));
t(fn()=>ia(gt(...['b'=>2,'a'=>1])));
t(fn()=>ia(call_user_func_array('gt',['b'=>2,'a'=>1])));
t(fn()=>ia(call_user_func_array('gt',['b'=>[],'a'=>1])));
t(fn()=>new L([]));
t(fn()=>new L(p:[]));
t(fn()=>new L(...['p'=>[]]));
t(fn()=>(new L)->m([]));
t(fn()=>(new L)->m(a:[]));
t(fn()=>(new L)->m(1,b:'x'));
t(fn()=>(new L)->m(...['b'=>'x','a'=>1]));
t(fn()=>call_user_func_array([new L,'m'],['b'=>'x','a'=>1]));
t(fn()=>call_user_func_array([new L,'m'],['a'=>1]));
t(fn()=>L::s('x'));
t(fn()=>L::s(a:'x'));
t(fn()=>L::s(...['a'=>'x']));
t(fn()=>call_user_func_array('L::s',['a'=>'x']));
t(function(){$o=new L;$o->p=[];return 1;});
t(function(){$o=new L;$o->p=5;return d($o->p);});
t(function(){$f=fn(float|string $a,int $b)=>d($a);return $f(...['b'=>'x','a'=>1]);});
t(function(){$f=fn(float|string $a,int $b)=>d($a);return $f(...['a'=>1]);});
t(function(){$f=fn(float|string $a,int $b)=>d($a);return $f(1);});
t(function(){$f=function(float|string $a,int $b){yield d($a);};return $f(1);});
t(function(){$f=function(float|string $a,int $b){yield d($a);};return ia($f(1,'x'));});
ft(1,[]);
