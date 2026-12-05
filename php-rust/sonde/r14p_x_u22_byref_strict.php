<?php declare(strict_types=1);
function f(float|string &$a){return $a;}
$x=1.5;var_dump(f($x));$y=5;f($y);
