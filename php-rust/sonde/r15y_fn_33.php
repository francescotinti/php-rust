<?php
function t(callable $f){static $n=0;$n++;$w=[];set_error_handler(function($no,$s)use(&$w){$w[]=$s;return true;});try{$f();echo "#$n ok\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}L ",$e->getLine(),"\n#{$n}F ",basename($e->getFile()),"\n";}restore_error_handler();foreach($w as $i=>$s)echo "#{$n}W$i $s\n";}
t(fn()=>gmp_scan0(num1:1,zzz_unknown:1));
t(fn()=>call_user_func_array('gmp_scan0',['num1'=>1,'zzz_unknown'=>1]));
t(function(){$n='gmp_scan0';return $n(...['num1'=>1,'zzz_unknown'=>1]);});
t(fn()=>gmp_scan1(start:1));
t(fn()=>call_user_func_array('gmp_scan1',['start'=>1]));
t(function(){$n='gmp_scan1';return $n(...['start'=>1]);});
t(fn()=>gmp_scan1(num1:1));
t(fn()=>call_user_func_array('gmp_scan1',['num1'=>1]));
t(function(){$n='gmp_scan1';return $n(...['num1'=>1]);});
t(fn()=>gmp_scan1(num1:1,zzz_unknown:1));
t(fn()=>call_user_func_array('gmp_scan1',['num1'=>1,'zzz_unknown'=>1]));
t(function(){$n='gmp_scan1';return $n(...['num1'=>1,'zzz_unknown'=>1]);});
t(fn()=>gmp_hamdist(num2:1));
t(fn()=>call_user_func_array('gmp_hamdist',['num2'=>1]));
t(function(){$n='gmp_hamdist';return $n(...['num2'=>1]);});
t(fn()=>gmp_hamdist(num1:1));
t(fn()=>call_user_func_array('gmp_hamdist',['num1'=>1]));
t(function(){$n='gmp_hamdist';return $n(...['num1'=>1]);});
t(fn()=>gmp_hamdist(num1:1,zzz_unknown:1));
t(fn()=>call_user_func_array('gmp_hamdist',['num1'=>1,'zzz_unknown'=>1]));
t(function(){$n='gmp_hamdist';return $n(...['num1'=>1,'zzz_unknown'=>1]);});
