<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e)," L",$e->getLine()," T",count($e->getTrace())," ",implode(">",array_map(fn($x)=>($x['class']??'').($x['type']??'').$x['function'].'@'.($x['line']??'-'),$e->getTrace())),"\n";}}
set_error_handler(function($n,$s,$f,$l){echo "[h$n:$s@$l]";return true;});

function f($a,$b,$c=0){return 1;}
function ft(int $a,int $b,int $c=0){return 1;}
class K{function m($a,$b,$c=0){return 1;} static function s($a,$b,$c=0){return 1;} function __invoke($a,$b,$c=0){return 1;}
 private function p($a,$b,$c=0){return 1;} function viaP(){return call_user_func_array([$this,'p'],['c'=>1,'a'=>2]);} function fccP(){return $this->p(...);}}
class Kc{function __construct($a,$b,$c=0){}}
$cl=function($a,$b,$c=0){return 1;};
foreach(['t','tl'] as $t){
$t(fn()=>call_user_func_array('f',['c'=>1,'a'=>2]));
$t(fn()=>call_user_func_array('f',['b'=>1]));
$t(fn()=>call_user_func_array('f',[1]));
$t(fn()=>call_user_func_array('f',[]));
$t(fn()=>call_user_func_array('f',['a'=>1]));
$t(fn()=>call_user_func_array([new K,'m'],['c'=>1,'a'=>2]));
$t(fn()=>call_user_func_array([new K,'m'],['b'=>1]));
$t(fn()=>call_user_func_array('K::s',['c'=>1,'a'=>2]));
$t(fn()=>call_user_func_array(['K','s'],['b'=>1]));
$t(fn()=>call_user_func_array(new K,['c'=>1,'a'=>2]));
$t(fn()=>call_user_func_array($cl,['c'=>1,'a'=>2]));
$t(fn()=>call_user_func_array($cl,['b'=>1]));
$t(fn()=>call_user_func_array(f(...),['c'=>1,'a'=>2]));
$t(fn()=>call_user_func_array((new K)->m(...),['b'=>1]));
$t(fn()=>call_user_func_array(K::s(...),['c'=>1,'a'=>2]));
$t(fn()=>(new K)->viaP());
$t(fn()=>call_user_func_array((new K)->fccP(),['b'=>2]));
$t(function(){$g='f';return $g(...['c'=>1,'a'=>2]);});
$t(function(){$g='f';return $g(...['b'=>1]);});
$t(function(){$g=[new K,'m'];return $g(...['c'=>1,'a'=>2]);});
$t(function(){$g='K::s';return $g(...['b'=>1]);});
$t(function(){$g=new K;return $g(...['c'=>1,'a'=>2]);});
$t(function()use($cl){return $cl(...['b'=>1]);});
$t(function(){$g=f(...);return $g(...['c'=>1,'a'=>2]);});
$t(function(){$c='Kc';return new $c(...['c'=>1,'a'=>2]);});
$t(fn()=>new Kc(...['b'=>1]));
$t(fn()=>f(...['c'=>1,'a'=>2]));
$t(fn()=>(new K)->m(...['b'=>1]));
$t(fn()=>K::s(...['c'=>1,'a'=>2]));
$t(function(){$m='m';return (new K)->$m(...['c'=>1,'a'=>2]);});
$t(function(){$m='s';return K::$m(...['b'=>1]);});
$t(fn()=>call_user_func_array('ft',['c'=>1,'a'=>2]));
$t(fn()=>call_user_func_array('call_user_func_array',['f',['c'=>1,'a'=>2]]));
$t(fn()=>array_map(fn($x)=>call_user_func_array('f',['b'=>$x]),[1]));
}
