<?php
function f($p, ...$a){ debug_print_backtrace(); var_dump(debug_backtrace()[0]["args"]); } f(1, bar: "x"); f(p: 2, q: 3);
