<?php
function val($x){ return $x; } $f='val'; $a=1; $b=&$a; $b=&$f($a); $b=9; var_dump($a); $c=fn($v)=>$v+1; $z=1; $y=&$z; $y=&$c($z); var_dump($y,$z);
