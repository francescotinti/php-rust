<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class S{function __toString(){echo "[ts]";return "s";}}
function g(string $a,$b,string $c=""){return 1;}
function fi(int $a,$b,int $c=0){return 1;}
t(fn()=>g(c:new S,a:"q"));
t(fn()=>fi(c:1.5,a:1));
