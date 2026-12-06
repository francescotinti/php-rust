<?php
function u($a=1,...$r){yield 1;throw new Exception('g');}
echo "#1 start\n";
foreach(u(k:5,j:6) as $v){echo "#2 $v\n";}
