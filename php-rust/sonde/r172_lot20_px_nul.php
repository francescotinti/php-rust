<?php
foreach (["posix_access", "posix_mkfifo", "posix_pathconf", "posix_getpwnam", "posix_getgrnam"] as $f) { try { var_dump(@$f("a\0b", 0)); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
