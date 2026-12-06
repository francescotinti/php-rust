<?php
#[\Deprecated("old")]
function dr(&$a,$b,$c){return 1;}
echo "#1 start\n";
$f='dr';
$f(...['a'=>1]);
echo "#2 not reached\n";
