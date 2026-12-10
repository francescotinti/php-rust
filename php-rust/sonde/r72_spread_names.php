<?php
function h(int ...$n) { echo (new Exception)->getTraceAsString(), "\n"; var_dump(func_get_args()); } h(...["x" => 1, "y" => 2]); h(...[1, 2], z: 3); $f = "h"; $f(4, w: 5); (function (...$r) { debug_print_backtrace(); })(1, a: 2);
