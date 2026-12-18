<?php
define("A", [1,[2,3],"k"=>["x"=>new stdClass]]); var_dump(A); define("B", 5); var_dump(define("B", 6)); $a=[1,2]; $b=&$a[0]; define("C", $a); $b=9; var_dump(C, $a);
