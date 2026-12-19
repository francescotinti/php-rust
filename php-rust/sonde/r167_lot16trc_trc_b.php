<?php
function f(...$a){ echo strlen((new Exception)->getTraceAsString()), "\n"; debug_print_backtrace(); } f(new class {});
