<?php
$f = fopen(__FILE__ === "Command line code" ? "/etc/hosts" : __FILE__, "r"); var_dump(posix_isatty($f), posix_ttyname($f)); $m = fopen("php://memory", "r+"); var_dump(posix_isatty($m), posix_ttyname($m)); var_dump(posix_isatty(PHP_INT_MAX));
