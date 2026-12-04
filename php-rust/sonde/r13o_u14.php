<?php
class D{function __destruct(){echo "d\n";}}
function f($a,$b,$c=0){}
try{f(c:new D,a:1);}catch(Error $e){echo "caught\n";echo $e->getMessage(),"\n";echo "msg\n";}
echo "after\n";unset($e);echo "end\n";
