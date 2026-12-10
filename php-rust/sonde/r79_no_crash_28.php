<?php
class T { function __destruct() { debug_print_backtrace(); echo (new Exception)->getTraceAsString(), "\n"; } } $t = new T; echo "e\n";
