<?php
class T { function __destruct() { echo "d\n"; } } register_shutdown_function(function () { debug_print_backtrace(); echo "sd\n"; }); $t = new T; throw new Exception("main");
