<?php
function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}} t(28, fn()=>Closure::fromCallable("nofunc")); t(29, fn()=>"nofunc"(...)); t(30, fn()=>is_callable("nofunc"));
