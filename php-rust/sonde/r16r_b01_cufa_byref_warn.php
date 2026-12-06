<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];try{$r=$f();$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".$e->getMessage();}
echo "#$n r $o\n#$n w ",implode("|",$GLOBALS['L']),"\n";}
function f3(&$a){return [$a];}
function g2(&$a,&$b=0){return [$a,$b];}
class K{function m(&$a,$b=0){return 1;} static function s($x,&$y=1){return 1;} function __invoke(&$a){return 1;}}
t(fn()=>call_user_func_array('f3',[2.5,'a'=>'x']));
t(function(){$v=1;return call_user_func_array('f3',[&$v,'a'=>'x']);});
t(fn()=>call_user_func_array('g2',[1,'b'=>2,'a'=>3]));
t(function(){$v=1;return call_user_func_array('g2',[&$v,'a'=>3,'b'=>2]);});
t(fn()=>call_user_func_array([new K,'m'],[1,'a'=>2]));
t(function(){$v=1;return call_user_func_array([new K,'m'],[&$v,'a'=>2]);});
t(function(){$v=1;return call_user_func_array('K::s',[1,&$v,'y'=>2]);});
t(function(){$v=1;return call_user_func_array(new K,[&$v,'a'=>2]);});
t(function(){$v=1;return call_user_func_array(function(&$a){return 1;},[&$v,'a'=>2]);});
t(fn()=>call_user_func_array('g2',['zz'=>1,'a'=>2]));
t(fn()=>call_user_func_array('g2',['a'=>2,'zz'=>1]));
t(fn()=>call_user_func_array('g2',['a'=>2,'b'=>3]));
t(function(){$v=1;return call_user_func_array('g2',[&$v,5,'b'=>6]);});
t(function(){$v=1;$w=2;return call_user_func_array('g2',[&$v,&$w,'b'=>6,'a'=>7]);});
t(function(){$v=1;return call_user_func_array('K::s',[1,&$v,'x'=>2,'y'=>3]);});
t(function(){$v=1;return call_user_func_array((new K)->m(...),[&$v,'a'=>2]);});
t(function(){$v=1;return call_user_func_array('g2',[&$v,'a'=>&$v]);});
t(function(){$v=1;return call_user_func_array('g2',['b'=>1,'b2'=>2]);});
t(function(){$v=1;return call_user_func_array('g2',['a'=>&$v,'b'=>2]);});
