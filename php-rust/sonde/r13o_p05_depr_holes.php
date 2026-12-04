<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e)," L",$e->getLine()," T",count($e->getTrace())," ",implode(">",array_map(fn($x)=>($x['class']??'').($x['type']??'').$x['function'].'@'.($x['line']??'-'),$e->getTrace())),"\n";}}
set_error_handler(function($n,$s,$f,$l){echo "[h$n:$s@$l]";return true;});

#[\Deprecated("m1")] function dp($a,$b,$c=0){return 1;}
#[\Deprecated] function dt(int $a,int $b=0){return 1;}
#[\Deprecated(since:"1.2")] function dg($a,$b){yield 1;}
#[\Deprecated] function dv($a,...$r){return count($r);}
class D{#[\Deprecated] function m($a,$b,$c=0){return 1;} #[\Deprecated("st")] static function s($a,$b,$c=0){return 1;}
 #[\Deprecated] function __construct($a=0,$b=0){} #[\Deprecated] function gm($a,$b){yield 1;} #[\Deprecated] function __invoke($a,$b){return 1;}}
#[Attribute] class Other{function __construct(){echo "[other-ctor]";}}
#[Other] function oa($a,$b,$c=0){return 1;}
#[Other] function og($a,$b){yield 1;}
t(fn()=>dp(b:1));
t(fn()=>dp(c:1,a:2));
t(fn()=>dp(1));
t(fn()=>dp());
t(fn()=>dp(1,2));
t(fn()=>dp(a:1,b:2));
t(fn()=>dt("x"));
t(fn()=>dt(b:"x",a:1));
t(fn()=>dt(b:1));
t(fn()=>dt(a:1,b:2));
t(fn()=>dg(1));
t(fn()=>dg(b:1));
t(fn()=>iterator_to_array(dg(1,2)));
t(fn()=>dv());
t(fn()=>dv(x:1));
t(fn()=>dv(1,x:1));
t(fn()=>(new D)->m(b:1));
t(fn()=>(new D)->m(1));
t(fn()=>D::s(c:1,a:1));
t(fn()=>D::s());
t(fn()=>(new D)->gm(1));
t(fn()=>(new D)(1));
t(fn()=>(new D)->__invoke(b:1));
t(fn()=>call_user_func_array('dp',['b'=>1]));
t(fn()=>call_user_func_array('dp',[1]));
t(fn()=>call_user_func_array([new D,'m'],['c'=>1,'a'=>2]));
t(fn()=>array_map('dp',[1]));
t(fn()=>oa(b:1));
t(fn()=>oa(c:1,a:1));
t(fn()=>oa(1));
t(fn()=>og(1));
t(fn()=>og(b:1));
t(fn()=>iterator_to_array(og(1,2)));
t(function(){$f='dp';return $f(...['b'=>1]);});
t(function(){$f=dp(...);return $f(...['c'=>1,'a'=>1]);});
