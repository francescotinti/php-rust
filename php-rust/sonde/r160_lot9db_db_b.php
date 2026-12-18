<?php
class A { function m($x) { debug_print_backtrace(DEBUG_BACKTRACE_PROVIDE_OBJECT | DEBUG_BACKTRACE_IGNORE_ARGS); echo "--\n"; debug_print_backtrace(0, -1); echo "--\n"; debug_print_backtrace(); echo "--\n"; debug_print_backtrace(0, 2); } } function g($o) { $o->m("q"); } function h() { g(new A); } h();
