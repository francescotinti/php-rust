<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",$e->getLine(),"\n";}}
class P2{public ?self $x=null;} class C2 extends P2{public ?P2 $x=null;} echo "ok\n"; class P3{function f(P3 $o){}} class C3 extends P3{function f(self $o){}} echo "bad\n";
