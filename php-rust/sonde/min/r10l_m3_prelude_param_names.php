<?php
// builtins implemented in the PHP prelude with parameter names that differ from PHP's: named keys now raise
function t($f){static $n=0;echo "#",++$n," ";try{echo json_encode($f()),"\n";}catch(Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
t(function(){$a=new SplFixedArray(2);call_user_func_array([$a,'offsetSet'],['index'=>0,'value'=>'v']);return call_user_func_array([$a,'offsetGet'],['index'=>0]);});
t(fn()=>call_user_func_array('xml_error_string',['error_code'=>1]));
t(function(){$r=new ReflectionProperty('Exception','message');$e=new Exception('x');call_user_func_array([$r,'setValue'],['objectOrValue'=>$e,'value'=>'y']);return $e->getMessage();});
t(function(){$f='xml_error_string';return $f(...['error_code'=>1]);});
