<?php
function ge($a,$b){yield 1;}
echo "before\n";
$f='ge'; $f(...['b'=>1]);
echo "after\n";
