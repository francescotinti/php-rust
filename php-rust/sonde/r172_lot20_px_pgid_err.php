<?php
foreach ([["posix_setpgid", [-1, 0]], ["posix_setpgid", [0, -5]], ["posix_getsid", [-1]], ["posix_getsid", [PHP_INT_MAX]], ["posix_setpgid", [PHP_INT_MAX, 0]]] as [$f, $a]) { try { var_dump($f(...$a)); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
