<?php
function mk() { return function () { static $n = 0; return ++$n; }; } $a = mk(); $a(); $a(); unset($a); $b = mk(); echo $b(), "\n";
