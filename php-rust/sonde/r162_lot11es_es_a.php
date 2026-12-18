<?php
function f(...$a){ debug_print_backtrace(); echo (new Exception)->getTraceAsString(), "\n"; } f("a\\b", "x\ny\tz\r", "caf\u{e9}", "\0\e\x7f", "0123456789abcd\\\\\\", "q'q\"q", "");
