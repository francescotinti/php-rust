<?php
$l = function &(&$x) { return $x = $x * $x; }; $y = 3; var_dump($l($y)); function &dyn() { $f = "strlen"; return $f("abc"); } var_dump(dyn()); function &clo() { $c = function &() { static $v = 1; return $v; }; return $c(); } $k =& clo(); var_dump($k);
