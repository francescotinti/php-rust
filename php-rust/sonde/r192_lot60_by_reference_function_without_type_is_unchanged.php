<?php
function &f() { return 5; } function &g() { static $s = "1"; return $s; } set_error_handler(function($n, $m) { echo "[$m]\n"; return true; }); $x = f(); var_dump($x); $y = &g(); $y .= "2"; var_dump(g());
