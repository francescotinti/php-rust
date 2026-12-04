<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/ passed in .* on line \d+/','',$e->getMessage()),"\n";}}
// A closure over a prelude function/method (first-class callable, Closure::fromCallable) given PHP's parameter name.
t(function(){$a=SplFixedArray::fromArray([7,8,9]);$f=$a->offsetGet(...);return call_user_func_array($f,['index'=>1]);});
t(function(){$a=SplFixedArray::fromArray([7,8,9]);$f=$a->offsetGet(...);return $f(...['index'=>2]);});
t(function(){$a=SplFixedArray::fromArray([7,8,9]);$f=Closure::fromCallable([$a,'offsetGet']);return call_user_func_array($f,['index'=>1]);});
t(function(){$f=SplFixedArray::fromArray(...);return call_user_func_array($f,['array'=>[1,2],'preserveKeys'=>false])->toArray();});
t(function(){$f=xml_error_string(...);return call_user_func_array($f,['error_code'=>2]);});
t(function(){$f=Closure::fromCallable('xml_error_string');return $f(...['error_code'=>2]);});
