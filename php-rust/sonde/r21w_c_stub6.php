<?php
function t(callable $f){static $n=0;++$n;try{$r=$f();echo "#$n ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){$a=$e->getTrace()[0];echo "#$n ",get_class($e),": ",preg_replace('/ in \\S+ on line/',' on line',$e->getMessage())," @",$e->getLine()," ",$a['function']," ",json_encode($a['args']??null),"\n";}}
set_error_handler(function($no,$s,$f,$l){echo "[E$no $s @$l]\n";return true;});

function f1($a,&...$r){return 'body';}
function m2($a,$b){return f1(...[1]);}
function m2o($a,$b=1){return f1(...[1]);}
function mo2($a=1,$b){return f1(...[1]);}
function mv(...$r){return f1(...[1]);}
function m1v($a,...$r){return f1(...[1]);}
function mi(int $a,string $b){return f1(...[1]);}
function mr(&$a,$b){return f1(...[1]);}
function mopt($a=1,$b=2){return f1(...[1]);}
function mg($a,$b){yield f1(...[1]);}
function m0(){return f1(...[1]);}
#[\Deprecated] function mdep($a,$b){return f1(...[1]);}
class K{ function m($a,$b){return f1(...[1]);} static function s($a,$b){return f1(...[1]);} 
 function __invoke($a,$b){return f1(...[1]);} function __call($n,$a){return f1(...[1]);} }
class K2{ function __construct($a,$b){ f1(...[1]); } }
t(fn()=>call_user_func_array('mdep',["a"=>1,"b"=>2]));
t(fn()=>call_user_func_array('mdep',["c"=>1]));
t(fn()=>array_map('mdep',[1]));
t(fn()=>(function(){$f='mdep';return $f(...['b'=>1]);})());
t(fn()=>(function(){$f=mdep(...);return $f(1);})());
t(fn()=>(new K)->m());
t(fn()=>K::s());
t(fn()=>new K2());
t(fn()=>iterator_to_array(mg()));
t(fn()=>(new K)->zz());
t(fn()=>(new K)->m(1));
t(fn()=>K::s(1));
t(fn()=>new K2(1));
t(fn()=>iterator_to_array(mg(1)));
t(fn()=>(new K)->zz(1));
t(fn()=>(new K)->m(b:1));
t(fn()=>K::s(b:1));
t(fn()=>new K2(b:1));
t(fn()=>iterator_to_array(mg(b:1)));
t(fn()=>(new K)->zz(b:1));
t(fn()=>(new K)->m(a:1));
t(fn()=>K::s(a:1));
t(fn()=>new K2(a:1));
t(fn()=>iterator_to_array(mg(a:1)));
t(fn()=>(new K)->zz(a:1));
t(fn()=>(new K)->m(1,2));
t(fn()=>K::s(1,2));
t(fn()=>new K2(1,2));
t(fn()=>iterator_to_array(mg(1,2)));
t(fn()=>(new K)->zz(1,2));
t(fn()=>(new K)->m(...["b"=>1]));
t(fn()=>K::s(...["b"=>1]));
t(fn()=>new K2(...["b"=>1]));
t(fn()=>iterator_to_array(mg(...["b"=>1])));
t(fn()=>(new K)->zz(...["b"=>1]));
t(fn()=>call_user_func_array([new K,'m'],[]));
t(fn()=>call_user_func_array('K::s',[]));
t(fn()=>call_user_func_array(new K,[]));
t(fn()=>(new ReflectionClass('K2'))->newInstanceArgs([]));
t(fn()=>iterator_to_array(call_user_func_array('mg',[])));
