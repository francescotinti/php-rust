<?php
function v10() { static $a = f10(); static $b = new stdClass, $c = $GLOBALS, $d = 1 + 1; return 1; } function f10() { return 2; } echo v10();
echo "Done\n";
