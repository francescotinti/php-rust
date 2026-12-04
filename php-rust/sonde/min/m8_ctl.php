<?php declare(strict_types=1);
#[\Deprecated("old")] function fdep(float|string $a){return $a;}
var_dump(fdep("s"));
function f1(float|string $a){return $a;}
try{var_dump(call_user_func_array('f1',["s",'x'=>1]));}catch(Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}
try{var_dump(call_user_func_array('f1',[5,'x'=>1]));}catch(Throwable $e){echo get_class($e),"\n";}
function f3(float|string $a,float|string $b="b"){return [$a,$b];}
try{var_dump(call_user_func_array('f3',['b'=>5]));}catch(Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}
$f='f1';try{var_dump($f(...[5,'x'=>1]));}catch(Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}
