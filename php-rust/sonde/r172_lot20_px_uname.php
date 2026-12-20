<?php
$u = posix_uname(); var_dump(array_keys($u), $u["sysname"] === php_uname("s"), $u["machine"] === php_uname("m"), $u["release"] === php_uname("r"), $u["nodename"] === php_uname("n"));
