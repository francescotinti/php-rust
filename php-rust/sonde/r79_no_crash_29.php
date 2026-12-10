<?php
class T { function __destruct() { f(); } } function f() { debug_print_backtrace(); var_dump(count(debug_backtrace())); } $t = new T; $u = [new T];
