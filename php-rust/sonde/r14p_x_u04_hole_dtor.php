<?php
function f($a,$b,$c=1){}
class D{function __destruct(){echo "[d]";f(c:1,a:1);}}
new D;
echo "end\n";
