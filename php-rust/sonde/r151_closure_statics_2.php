<?php
function mk() { return function () { static $n = 0; return ++$n; }; } $a = mk(); $a(); unset($a); $o = new stdClass; unset($o); $b = mk(); echo $b(), "\n";
