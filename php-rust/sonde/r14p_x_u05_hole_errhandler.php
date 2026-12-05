<?php
function f($a,$b,$c=1){}
set_error_handler(function($n,$s){echo "[eh]";f(c:1,a:1);});
echo $undef;
echo "end\n";
