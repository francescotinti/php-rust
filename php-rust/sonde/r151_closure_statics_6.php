<?php
function mk() { return function () { static $n = 0; return ++$n; }; } for ($i = 0; $i < 3; $i++) { $a = mk(); echo $a(), $a(), " "; unset($a); } echo "\n";
