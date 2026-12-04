<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/,? called in.*| in \/.*/','',$e->getMessage()),"\n";}}
set_error_handler(function($no,$s){echo "[E$no ",preg_replace('/,? called in.*| in \/.*/','',$s),"]";return true;});
require __DIR__.'/inc/lib_k.inc';
if(true){ function cond($a,$b='B'){return "cond:$a:$b";} }
function outer(){ if(!function_exists('inner')){ function inner($a,$b='B'){return "inner:$a:$b";} } return 1; }
t(fn()=>call_user_func_array('Lib\\lf',['b'=>1,'a'=>2]));
t(fn()=>call_user_func_array('\\Lib\\lf',['b'=>1,'a'=>2]));
t(fn()=>call_user_func_array('lib\\LF',['b'=>1,'a'=>2]));
t(fn()=>call_user_func_array('Lib\\LC::s',['b'=>1,'a'=>2]));
t(fn()=>call_user_func_array(['Lib\\LC','s'],['b'=>1,'a'=>2]));
t(fn()=>call_user_func_array([new Lib\LC,'m'],['b'=>1,'a'=>2]));
t(fn()=>call_user_func_array('cond',['b'=>1,'a'=>2]));
t(function(){outer();return call_user_func_array('inner',['b'=>1,'a'=>2]);});
t(fn()=>call_user_func_array('late',['b'=>1,'a'=>2]));
t(fn()=>Lib\viaCufa('Lib\\lf',['b'=>1,'a'=>2]));
t(fn()=>Lib\viaCufa('late',['b'=>1,'a'=>2]));
t(fn()=>Lib\viaCufa('cond',['b'=>1,'a'=>2]));
t(fn()=>Lib\viaSpread('Lib\\lf',['b'=>1,'a'=>2]));
t(fn()=>Lib\viaSpread('late',['b'=>1,'a'=>2]));
t(fn()=>Lib\viaSpread('cond',['b'=>1,'a'=>2]));
t(fn()=>Lib\viaSpread('inner',['b'=>1,'a'=>2]));
t(fn()=>Lib\viaSpread('Lib\\LC::s',['b'=>1,'a'=>2]));
t(fn()=>Lib\unq(['b'=>1,'a'=>2]));
t(fn()=>Lib\unq([1,2]));
t(fn()=>Lib\unqb(['string'=>'abc']));
t(fn()=>Lib\unqb(['abc']));
t(fn()=>Lib\unqs(['x'=>2,'string'=>'abc']));
t(fn()=>Lib\unqs(['string'=>'abc']));
t(fn()=>Lib\unqp(['length'=>3,'string'=>'a','pad_string'=>'-']));
t(fn()=>Lib\unqp(['string'=>'a','length'=>3,'pad_string'=>'-']));
t(fn()=>Lib\viaCufa('strlen',['string'=>'abc']));
t(fn()=>Lib\viaCufa('Lib\\strlen',['string'=>'abc']));
t(fn()=>Lib\viaSpread('strlen',['string'=>'abc']));
t(fn()=>Lib\old(a:2));
t(fn()=>Lib\viaCufa('Lib\\old',['a'=>3]));
t(fn()=>(new Lib\LC)->dm());
t(function(){eval('function ev($a,$b="B"){return "ev:$a:$b";}');return call_user_func_array('ev',['b'=>1,'a'=>2]);});
t(function(){eval('#[\\Deprecated("ev")] function evd($a=1){return "evd:$a";}');return evd(2);});
t(function(){$f='ev';return $f(...['b'=>1,'a'=>2]);});
t(function(){$f='cond';return $f(...['b'=>1,'a'=>2]);});
t(function(){$f='inner';return $f(...['b'=>1,'a'=>2]);});
t(function(){$f='late';return $f(...['b'=>1,'a'=>2]);});
t(function(){$f='LATE';return $f(...['b'=>1,'a'=>2]);});
t(function(){$f='\\late';return $f(...['b'=>1,'a'=>2]);});
t(fn()=>late(...['b'=>1,'a'=>2]));
t(fn()=>cond(...['b'=>1,'a'=>2]));
t(fn()=>inner(...['b'=>1,'a'=>2]));
function late($a,$b='B'){return "late:$a:$b";}
