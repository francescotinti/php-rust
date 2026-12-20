<?php
foreach (["posix_getuid" => [1], "posix_setuid" => [], "posix_setpgid" => [1], "posix_access" => [], "posix_getpwnam" => [[]], "posix_getpwuid" => ["x"], "posix_mkfifo" => ["a"], "posix_strerror" => [null]] as $f => $a) { try { @$f(...$a); echo "$f ok\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
