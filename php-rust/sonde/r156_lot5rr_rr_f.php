<?php
function &src() { static $a = [1, 2]; return $a; } function &mid() { return src(); } $r =& mid(); $r[] = 3; var_dump(src()); function &nul() { return undefined_fn_guard(); } function undefined_fn_guard() { return null; } var_dump(nul());
