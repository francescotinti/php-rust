<?php
$a = function () { static $n = 0; return ++$n; }; echo $a(), $a(); unset($a); $b = function () { static $m = 10; return ++$m; }; echo " ", $b(), "\n";
