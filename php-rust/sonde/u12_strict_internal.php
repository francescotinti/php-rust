<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class A{ public float|string $p=1.0; }
t(fn()=>round(5)); t(fn()=>sqrt(4)); t(fn()=>str_repeat("a",3)); t(fn()=>number_format(5)); t(fn()=>strlen(5)); t(fn()=>round("5")); t(fn()=>intdiv(5,2));
t(fn()=>array_sum([1,2.5])); t(fn()=>max(1,2.5)); t(fn()=>floor(5)); t(fn()=>fdiv(1,2)); t(fn()=>is_nan(5)); t(fn()=>abs(-5)); t(fn()=>pow(2,3)); t(fn()=>usleep(0));
t(function(){$o=unserialize('O:1:"A":1:{s:1:"p";i:5;}');return $o->p;}); t(function(){$o=new A;(new ReflectionProperty('A','p'))->setValue($o,5);return $o->p;});
t(function(){$o=new A;foreach(['p'=>5] as $k=>$v){$o->$k=$v;}return $o->p;}); t(function(){$o=new A;$o->p=json_decode('5');return $o->p;});
t(function(){$o=new A;$o->p=count([1,2]);return $o->p;}); t(function(){$o=new A;$o->p=strlen("abc");return $o->p;}); t(fn()=>var_export((function(float|string $x){return func_get_args();})(5),true));
t(fn()=>settype($GLOBALS['q'],"integer"));
