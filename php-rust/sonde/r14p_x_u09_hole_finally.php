<?php
function f($a,$b,$c=1){}
function w(){try{f(c:1,a:1);}finally{echo "[fin]\n";}}
w();
