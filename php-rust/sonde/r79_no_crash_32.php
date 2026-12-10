<?php
class T { function __destruct() { debug_print_backtrace(); } } function g() { $t = new T; } g(); $u = new T; $u = null; echo "e\n";
