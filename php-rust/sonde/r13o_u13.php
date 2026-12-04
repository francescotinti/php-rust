<?php
class D{function __destruct(){echo "d\n";}}
function f($a,$b,$c=0){}
try{f(c:new D,a:1);}catch(Error $e){echo "caught\n";}
echo "after\n";
