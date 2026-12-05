<?php
function t(callable $f){static $n=0;$n++;$w=[];set_error_handler(function($no,$s)use(&$w){$w[]=$s;return true;});try{$f();echo "#$n ok\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}L ",$e->getLine(),"\n#{$n}F ",basename($e->getFile()),"\n";}restore_error_handler();foreach($w as $i=>$s)echo "#{$n}W$i $s\n";}
t(fn()=>ReflectionReference::fromArrayElement(key:1));
t(fn()=>call_user_func_array('ReflectionReference::fromArrayElement',['key'=>1]));
t(fn()=>call_user_func_array(['ReflectionReference','fromArrayElement'],['key'=>1]));
t(fn()=>ReflectionReference::fromArrayElement(array:1));
t(fn()=>call_user_func_array('ReflectionReference::fromArrayElement',['array'=>1]));
t(fn()=>call_user_func_array(['ReflectionReference','fromArrayElement'],['array'=>1]));
t(fn()=>ReflectionReference::fromArrayElement(array:1,zzz_unknown:1));
t(fn()=>call_user_func_array('ReflectionReference::fromArrayElement',['array'=>1,'zzz_unknown'=>1]));
t(fn()=>call_user_func_array(['ReflectionReference','fromArrayElement'],['array'=>1,'zzz_unknown'=>1]));
