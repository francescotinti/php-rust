<?php
$f = function () { static $n = 0; return ++$n; }; $f(); $g = clone $f; echo $g(), $g(), " "; unset($g); $h = clone $f; echo $h(), "\n";
