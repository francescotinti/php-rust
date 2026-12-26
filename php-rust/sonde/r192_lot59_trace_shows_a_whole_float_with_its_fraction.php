<?php
function f($a, $b, $c, $d) { return (new Exception)->getTraceAsString(); } echo f(1.0, -2.0, 1.5, 1e100), "\n"; echo f(0.0, 100000.0, 3, "1.0"), "\n";
