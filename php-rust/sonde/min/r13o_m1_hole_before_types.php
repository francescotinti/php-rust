<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function f(int $a,int $b,int $c=0){return 1;}
t(fn()=>f(c:"x",a:1));
t(fn()=>f(b:"x"));
