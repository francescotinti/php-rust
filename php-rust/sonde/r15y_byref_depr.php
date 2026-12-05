<?php
function t(callable $f){static $n=0;$n++;$w=[];set_error_handler(function($no,$s)use(&$w){$w[]=$s;return true;});try{$r=$f();echo "#$n ok ",json_encode($r),"\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}L ",$e->getLine(),"\n#{$n}F ",basename($e->getFile()),"\n#{$n}T ",count($e->getTrace()),"\n";}restore_error_handler();foreach($w as $i=>$s)echo "#{$n}W$i $s\n";}
#[\Deprecated] function d(&$a,$b,$c=0){return 1;}
#[\Deprecated] function e($a,$b,$c=0){return 1;}
t(function(){return call_user_func_array('d',['a'=>1]);});
t(function(){return call_user_func_array('d',['c'=>1,'a'=>1]);});
t(function(){return d(a:1);});
t(function(){return d(c:1,a:1);});
t(function(){$x=1;return d(a:$x);});
t(function(){$x=1;return d(c:1,a:$x);});
t(function(){$g='d';return $g(...['a'=>1]);});
t(function(){return e(c:1,a:1);});
t(function(){return call_user_func_array('e',['c'=>1,'a'=>1]);});
t(function(){return call_user_func_array('array_map',['array'=>[1],'callback'=>function($v){function_exists('uf2') or eval('function uf2(&$a,$b,$c=0){return 1;}'); try{ return uf2(c:1,a:1);}catch(\Throwable $e){return get_class($e).": ".$e->getMessage()." L".$e->getLine()." T".count($e->getTrace());}}]);});
