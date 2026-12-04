<?php
function p($a,$b,$c=3){return 1;}
echo "before\n";
$f='p'; $f(...['b'=>1]);
echo "after\n";
