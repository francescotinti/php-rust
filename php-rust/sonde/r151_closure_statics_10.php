<?php
function mk() { return function () { static $n = 0; yield ++$n; }; } $a = mk(); foreach ($a() as $v) echo $v; foreach ($a() as $v) echo $v; unset($a, $v); $b = mk(); foreach ($b() as $v) echo $v; echo "\n";
