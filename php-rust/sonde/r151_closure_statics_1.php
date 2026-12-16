<?php
function mk() { return function () { static $n = 0; return ++$n; }; } $a = mk(); echo $a(); $a = mk(); echo $a(); $a = mk(); echo $a(), "\n";
