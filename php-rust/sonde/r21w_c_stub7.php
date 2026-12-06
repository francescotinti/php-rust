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
t(fn()=>call_user_func_array([new K,'m'],[1]));
t(fn()=>call_user_func_array('K::s',[1]));
t(fn()=>call_user_func_array(new K,[1]));
t(fn()=>(new ReflectionClass('K2'))->newInstanceArgs([1]));
t(fn()=>iterator_to_array(call_user_func_array('mg',[1])));
t(fn()=>call_user_func_array([new K,'m'],["b"=>1]));
t(fn()=>call_user_func_array('K::s',["b"=>1]));
t(fn()=>call_user_func_array(new K,["b"=>1]));
t(fn()=>(new ReflectionClass('K2'))->newInstanceArgs(["b"=>1]));
t(fn()=>iterator_to_array(call_user_func_array('mg',["b"=>1])));
t(fn()=>call_user_func_array([new K,'m'],["a"=>1]));
t(fn()=>call_user_func_array('K::s',["a"=>1]));
t(fn()=>call_user_func_array(new K,["a"=>1]));
t(fn()=>(new ReflectionClass('K2'))->newInstanceArgs(["a"=>1]));
t(fn()=>iterator_to_array(call_user_func_array('mg',["a"=>1])));
