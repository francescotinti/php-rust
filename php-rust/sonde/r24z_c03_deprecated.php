<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}

set_error_handler(function($n,$s,$f,$l){echo "[E$n:$s@$l]";return true;});
#[\Deprecated("msg")] function dp($a,$b=2){return d(func_get_args());}
#[\Deprecated] function dg($a,$b){yield $a;}
class DK{ #[\Deprecated("m")] function m($a,$b=2){return d($a,$b);} #[\Deprecated("s")] static function s($a){return d($a);} #[\Deprecated("c")] function __construct(public $x=1){} }
t(fn()=>dp(...['a'=>1],...[5]));
t(fn()=>dp(...['b'=>1]));
t(fn()=>dp(...['a'=>1,'a2'=>2]));
t(fn()=>dp(...['a'=>1],...['a'=>2]));
t(fn()=>d(iterator_to_array(dg(...['a'=>1],...[5]))));
t(fn()=>d(iterator_to_array(dg(...['b'=>1]))));
t(fn()=>d(iterator_to_array(dg(1))));
t(fn()=>(new DK)->m(...['a'=>1],...[5]));
t(fn()=>(new DK)->m(...['b'=>1]));
t(fn()=>DK::s(...['a'=>1],...[5]));
t(fn()=>DK::s(...['a'=>1,5]));
t(fn()=>d(new DK(...['x'=>1],...[5])));
t(fn()=>d(new DK(...['y'=>1])));
t(fn()=>call_user_func_array('dp',['b'=>1]));
t(fn()=>call_user_func_array([new DK,'m'],['a'=>1,'b'=>3]));
t(fn()=>array_map('dp',[1,2]));
t(function(){$f=dp(...);return $f(...['a'=>1],...[5]);});

