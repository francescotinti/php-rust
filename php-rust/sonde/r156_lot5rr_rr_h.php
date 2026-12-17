<?php
function &f() { static $v = 1; return $v; } function &g() { try { return f(); } finally { echo "fin\n"; } } $r =& g(); $r = 5; var_dump(f()); function &h($c) { if ($c) { return f(); } return f(); } $s =& h(true); $s = 6; var_dump(f());
