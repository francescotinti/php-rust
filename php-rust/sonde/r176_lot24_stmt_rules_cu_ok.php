<?php
$a = 1; $b = 2;
$fn = function($c) use ($a, &$b) { return $a; };
echo "ok";
