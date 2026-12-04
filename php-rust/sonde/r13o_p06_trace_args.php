<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e)," L",$e->getLine()," T",count($e->getTrace())," ",implode(">",array_map(fn($x)=>($x['class']??'').($x['type']??'').$x['function'].'@'.($x['line']??'-'),$e->getTrace())),"\n";}}
set_error_handler(function($n,$s,$f,$l){echo "[h$n:$s@$l]";return true;});

function ta(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",json_encode($r),"\n";}catch(\Throwable $e){$tr=$e->getTrace();echo get_class($e)," ",json_encode($tr[0]['args']??'noargs')," fn=",$tr[0]['function'],"\n";}}
function f($a,$b,$c=0){return func_get_args();}
function fn0($a=1,$b=2,$c=3){return [func_num_args(),func_get_args()];}
function fvv($a=1,...$r){return [func_num_args(),func_get_args(),$r];}
function g2($a,$b){yield 1;}
class K{function m($a,$b,$c=0){return 1;} static function s($a,$b){return 1;}}
ini_set('zend.exception_ignore_args','0');
ta(fn()=>f(c:1,a:2));
ta(fn()=>f(b:1));
ta(fn()=>f(1));
ta(fn()=>f());
ta(fn()=>g2(1));
ta(fn()=>g2(b:5));
ta(fn()=>(new K)->m(c:1,a:2));
ta(fn()=>K::s(b:3));
ta(fn()=>K::s(7));
ta(fn()=>call_user_func_array('f',['c'=>1,'a'=>2]));
ta(fn()=>call_user_func_array('f',['b'=>1]));
ta(fn()=>call_user_func_array('g2',[1]));
ta(fn()=>fn0(1,2));
ta(fn()=>fn0(a:5));
ta(fn()=>fn0(1,2,3));
ta(fn()=>fvv(1,2,3));
ta(fn()=>fvv());
ta(fn()=>fvv(a:4));
ta(fn()=>call_user_func_array('fn0',[1,'b'=>5]));
ta(fn()=>call_user_func_array('fvv',[1,2]));
ta(fn()=>f(1,2));
ta(fn()=>f(a:1,b:2));
ta(fn()=>f(1,b:2));
ta(fn()=>f(1,2,3,4));
function thr($a,$b=2){throw new Exception("x");}
ta(fn()=>thr(1));
ta(fn()=>thr(a:1));
ta(fn()=>thr(b:1,a:3));
ta(fn()=>call_user_func_array('thr',['a'=>1]));
ta(fn()=>call_user_func_array('thr',[1,'b'=>8]));
ta(function(){$f='thr';return $f(...['b'=>4,'a'=>5]);});
function bt($a,$b=2){return array_map(fn($x)=>[$x['function'],$x['args']??null],debug_backtrace())[0];}
ta(fn()=>bt(1));
ta(fn()=>bt(b:1,a:3));
ta(fn()=>call_user_func_array('bt',['a'=>1]));
ta(fn()=>call_user_func_array('bt',['b'=>1,'a'=>3]));
