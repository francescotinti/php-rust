<?php
var_dump(posix_kill(999999, 0), posix_get_last_error(), posix_strerror(posix_get_last_error())); try { posix_kill(PHP_INT_MAX, 0); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
