<?php
$p = sys_get_temp_dir() . "/phpr_fifo_" . getmypid(); @unlink($p); var_dump(posix_mkfifo($p, 0600), filetype($p), posix_mkfifo($p, 0600), posix_get_last_error() === 17, posix_strerror(17)); unlink($p);
