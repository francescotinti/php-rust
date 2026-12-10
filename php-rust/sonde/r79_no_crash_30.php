<?php
function f() { debug_print_backtrace(); var_dump(debug_backtrace()[1] ?? null); echo (new Exception)->getTraceAsString(), "\n"; } register_shutdown_function(function () { f(); });
