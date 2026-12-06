<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function g(...$r){return count($r);}
function m(...$r){return g(...$r);}
function mc(...$r){return call_user_func_array('g',$r);}
t(function(){$f='m';return $f(...['p'=>2],...[1,2]);});
t(function(){$f='mc';return $f(...['p'=>2],...[1,2]);});
t(function(){$f=function(...$r){return g(...$r);};return $f(...['p'=>2],...[1]);});
t(function(){$f='g';return $f(...['p'=>2],...[1,2]);});
