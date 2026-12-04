<?php
function p($a,$b,$c=3){return 1;}
echo "before\n";
$f='p'; $f(...['c'=>'x','a'=>1]);
echo "after\n";
