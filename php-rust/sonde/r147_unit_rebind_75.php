<?php
function run() { $x = 1; eval('$r = &$x; $r = 2;'); echo $x, isset($r) ? " set $r" : " unset"; $r = 9; echo " ", $x; } run();
