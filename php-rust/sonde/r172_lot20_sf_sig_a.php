<?php
pcntl_signal(SIGUSR1, function ($n, $i) { unset($i["pid"]); var_dump($n === SIGUSR1, $i["signo"] === SIGUSR1, $i["errno"], $i["code"], array_keys($i), $i["uid"] === posix_getuid()); }); posix_kill(posix_getpid(), SIGUSR1); pcntl_signal_dispatch();
