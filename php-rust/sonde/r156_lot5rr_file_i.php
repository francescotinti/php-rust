<?php
set_error_handler(function ($n, $s, $f, $l) { echo "[$n] $s :$l\n"; return true; }); function v() { return 1; }
function &w() {
  return v();
}
$a = w(); $b =& w(); function &gen() { yield 1; } function &u() { return gen(); } var_dump(get_class(u()));
