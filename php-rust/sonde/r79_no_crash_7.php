<?php
class S { function __destruct() { echo count($GLOBALS["list"]), "\n"; $GLOBALS["list"][] = 9; echo count($GLOBALS["list"]), "\n"; debug_print_backtrace(); } } $list = [1, 2]; $s = new S; register_shutdown_function(function () { echo "shutdown ", count($GLOBALS["list"]), "\n"; });
