<?php
function ty(int $a,string $b,$c=3){return 1;}
echo "before\n";
$f='ty'; $f(...['b'=>[],'c'=>1]);
echo "after\n";
