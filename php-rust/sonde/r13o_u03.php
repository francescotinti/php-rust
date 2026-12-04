<?php
function g($a,$b){yield 1;}
echo "pre\n";
$x=g(1);
echo "post\n";
