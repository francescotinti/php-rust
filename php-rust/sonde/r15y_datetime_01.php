<?php
function t(callable $f){static $n=0;$n++;$w=[];set_error_handler(function($no,$s)use(&$w){$w[]=$s;return true;});try{$f();echo "#$n ok\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}L ",$e->getLine(),"\n#{$n}F ",basename($e->getFile()),"\n";}restore_error_handler();foreach($w as $i=>$s)echo "#{$n}W$i $s\n";}
t(fn()=>DateTime::createFromFormat(timezone:1));
t(fn()=>call_user_func_array('DateTime::createFromFormat',['timezone'=>1]));
t(fn()=>call_user_func_array(['DateTime','createFromFormat'],['timezone'=>1]));
t(fn()=>DateTime::createFromFormat(format:1));
t(fn()=>call_user_func_array('DateTime::createFromFormat',['format'=>1]));
t(fn()=>call_user_func_array(['DateTime','createFromFormat'],['format'=>1]));
t(fn()=>DateTime::createFromFormat(format:1,zzz_unknown:1));
t(fn()=>call_user_func_array('DateTime::createFromFormat',['format'=>1,'zzz_unknown'=>1]));
t(fn()=>call_user_func_array(['DateTime','createFromFormat'],['format'=>1,'zzz_unknown'=>1]));
t(fn()=>DateTime::createFromFormat(format:1,timezone:1));
t(fn()=>call_user_func_array('DateTime::createFromFormat',['format'=>1,'timezone'=>1]));
t(fn()=>call_user_func_array(['DateTime','createFromFormat'],['format'=>1,'timezone'=>1]));
t(fn()=>(new DateTime('2020-01-01 00:00:00 UTC'))->diff(other:1));
t(fn()=>call_user_func_array([new DateTime('2020-01-01 00:00:00 UTC'),'diff'],['other'=>1]));
t(function(){$c=[new DateTime('2020-01-01 00:00:00 UTC'),'diff'];return $c(...['other'=>1]);});
t(fn()=>(new DateTime('2020-01-01 00:00:00 UTC'))->diff(other:1));
t(fn()=>call_user_func_array([new DateTime('2020-01-01 00:00:00 UTC'),'diff'],['other'=>1]));
t(function(){$c=[new DateTime('2020-01-01 00:00:00 UTC'),'diff'];return $c(...['other'=>1]);});
t(fn()=>(new DateTime('2020-01-01 00:00:00 UTC'))->diff(other:1,zzz_unknown:1));
t(fn()=>call_user_func_array([new DateTime('2020-01-01 00:00:00 UTC'),'diff'],['other'=>1,'zzz_unknown'=>1]));
t(function(){$c=[new DateTime('2020-01-01 00:00:00 UTC'),'diff'];return $c(...['other'=>1,'zzz_unknown'=>1]);});
