<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];try{$r=$f();$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".$e->getMessage();}
echo "#$n r $o\n#$n w ",implode("|",$GLOBALS['L']),"\n";}
function f(int $a,float|string &$d='fs'){return [$a,$d];}
function g(int $a,int &$d=0){return [$a,$d];}
class K{function m(int $a,array &$d=[]){return [$a,$d];} function gen(int $a,string &$d='s'){yield [$a,$d];}}
t(fn()=>call_user_func_array('f',[1,'d'=>null]));
t(fn()=>call_user_func_array('f',[1,null]));
t(fn()=>call_user_func_array('g',[1,'d'=>'zz']));
t(fn()=>call_user_func_array('g',[1,'zz']));
t(fn()=>call_user_func_array('g',['d'=>[],'a'=>1]));
t(fn()=>call_user_func_array([new K,'m'],[1,'d'=>5]));
t(fn()=>call_user_func_array([new K,'m'],[1,5]));
t(function(){$f='g';return $f(...[1,'d'=>'zz']);});
t(function(){$f='g';return $f(...[1,'zz']);});
t(function(){$r=call_user_func_array([new K,'gen'],[1,'d'=>null]);return iterator_to_array($r,false);});
t(function(){$r=call_user_func_array([new K,'gen'],[1,null]);return iterator_to_array($r,false);});
