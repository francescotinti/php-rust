<?php
function t(callable $f){static $n=0;$n++;$w=[];set_error_handler(function($no,$s)use(&$w){$w[]=$s;return true;});try{$f();echo "#$n ok\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}L ",$e->getLine(),"\n#{$n}F ",basename($e->getFile()),"\n";}restore_error_handler();foreach($w as $i=>$s)echo "#{$n}W$i $s\n";}
t(fn()=>(new SplPriorityQueue)->compare(priority2:1));
t(fn()=>call_user_func_array([new SplPriorityQueue,'compare'],['priority2'=>1]));
t(function(){$c=[new SplPriorityQueue,'compare'];return $c(...['priority2'=>1]);});
t(fn()=>(new SplPriorityQueue)->compare(priority1:1));
t(fn()=>call_user_func_array([new SplPriorityQueue,'compare'],['priority1'=>1]));
t(function(){$c=[new SplPriorityQueue,'compare'];return $c(...['priority1'=>1]);});
t(fn()=>(new SplPriorityQueue)->compare(priority1:1,zzz_unknown:1));
t(fn()=>call_user_func_array([new SplPriorityQueue,'compare'],['priority1'=>1,'zzz_unknown'=>1]));
t(function(){$c=[new SplPriorityQueue,'compare'];return $c(...['priority1'=>1,'zzz_unknown'=>1]);});
t(fn()=>(new SplPriorityQueue)->insert(priority:1));
t(fn()=>call_user_func_array([new SplPriorityQueue,'insert'],['priority'=>1]));
t(function(){$c=[new SplPriorityQueue,'insert'];return $c(...['priority'=>1]);});
t(fn()=>(new SplPriorityQueue)->insert(value:1));
t(fn()=>call_user_func_array([new SplPriorityQueue,'insert'],['value'=>1]));
t(function(){$c=[new SplPriorityQueue,'insert'];return $c(...['value'=>1]);});
t(fn()=>(new SplPriorityQueue)->insert(value:1,zzz_unknown:1));
t(fn()=>call_user_func_array([new SplPriorityQueue,'insert'],['value'=>1,'zzz_unknown'=>1]));
t(function(){$c=[new SplPriorityQueue,'insert'];return $c(...['value'=>1,'zzz_unknown'=>1]);});
