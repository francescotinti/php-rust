<?php
function c($x) { debug_print_backtrace(0, 1); echo "--\n"; debug_print_backtrace(0, 0); echo "--\n"; debug_print_backtrace(limit: 1); echo "--\n"; debug_print_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 1); } function b() { c(1); } b();
