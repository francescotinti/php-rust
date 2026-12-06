<?php
set_error_handler(function($no,$s){throw new ErrorException($s);});
function t(callable $f){static $n=0;$n++;try{$r=$f();echo "#$n ok ",json_encode($r),"\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n";}}
function f3(&$a,$b=0){return [$a,$b];}
t(function(){$v=1;return call_user_func_array('f3',[&$v,'a'=>'x']);});
t(function(){$v=1;return call_user_func_array('f3',[&$v,5,'b'=>'x','a'=>1]);});
t(fn()=>call_user_func_array('f3',['zz'=>1,'a'=>2]));
