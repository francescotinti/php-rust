<?php
pcntl_signal(SIGHUP, function ($n, $i) { var_dump(array_keys($i)); }); pcntl_signal(SIGUSR2, function ($n, $i) { var_dump(array_keys($i), $i["pid"] === posix_getpid()); }); posix_kill(posix_getpid(), SIGHUP); posix_kill(posix_getpid(), SIGUSR2); pcntl_signal_dispatch();
