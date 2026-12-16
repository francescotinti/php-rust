<?php
function mk() { return function () { static $n = 0; return ++$n; }; } $a = mk(); $b = mk(); echo $a(), $a(), $b(), $a(), $b(), "\n";
