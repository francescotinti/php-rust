<?php
function t(callable $f){static $n=0;$n++;$w=[];set_error_handler(function($no,$s)use(&$w){$w[]=$s;return true;});try{$f();echo "#$n ok\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}L ",$e->getLine(),"\n#{$n}F ",basename($e->getFile()),"\n";}restore_error_handler();foreach($w as $i=>$s)echo "#{$n}W$i $s\n";}
t(fn()=>(new ReflectionClass('stdClass'))->getProperty(name:1));
t(fn()=>call_user_func_array([new ReflectionClass('stdClass'),'getProperty'],['name'=>1]));
t(function(){$c=[new ReflectionClass('stdClass'),'getProperty'];return $c(...['name'=>1]);});
t(fn()=>(new ReflectionClass('stdClass'))->getProperty(name:1,zzz_unknown:1));
t(fn()=>call_user_func_array([new ReflectionClass('stdClass'),'getProperty'],['name'=>1,'zzz_unknown'=>1]));
t(function(){$c=[new ReflectionClass('stdClass'),'getProperty'];return $c(...['name'=>1,'zzz_unknown'=>1]);});
t(fn()=>(new ReflectionClass('stdClass'))->getMethod(name:1));
t(fn()=>call_user_func_array([new ReflectionClass('stdClass'),'getMethod'],['name'=>1]));
t(function(){$c=[new ReflectionClass('stdClass'),'getMethod'];return $c(...['name'=>1]);});
t(fn()=>(new ReflectionClass('stdClass'))->getMethod(name:1));
t(fn()=>call_user_func_array([new ReflectionClass('stdClass'),'getMethod'],['name'=>1]));
t(function(){$c=[new ReflectionClass('stdClass'),'getMethod'];return $c(...['name'=>1]);});
t(fn()=>(new ReflectionClass('stdClass'))->getMethod(name:1,zzz_unknown:1));
t(fn()=>call_user_func_array([new ReflectionClass('stdClass'),'getMethod'],['name'=>1,'zzz_unknown'=>1]));
t(function(){$c=[new ReflectionClass('stdClass'),'getMethod'];return $c(...['name'=>1,'zzz_unknown'=>1]);});
t(fn()=>(new ReflectionClass('stdClass'))->hasMethod(name:1));
t(fn()=>call_user_func_array([new ReflectionClass('stdClass'),'hasMethod'],['name'=>1]));
t(function(){$c=[new ReflectionClass('stdClass'),'hasMethod'];return $c(...['name'=>1]);});
t(fn()=>(new ReflectionClass('stdClass'))->hasMethod(name:1));
t(fn()=>call_user_func_array([new ReflectionClass('stdClass'),'hasMethod'],['name'=>1]));
t(function(){$c=[new ReflectionClass('stdClass'),'hasMethod'];return $c(...['name'=>1]);});
t(fn()=>(new ReflectionClass('stdClass'))->hasMethod(name:1,zzz_unknown:1));
t(fn()=>call_user_func_array([new ReflectionClass('stdClass'),'hasMethod'],['name'=>1,'zzz_unknown'=>1]));
t(function(){$c=[new ReflectionClass('stdClass'),'hasMethod'];return $c(...['name'=>1,'zzz_unknown'=>1]);});
