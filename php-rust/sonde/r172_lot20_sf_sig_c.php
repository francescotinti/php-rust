<?php
pcntl_signal(SIGUSR1, function () { try { (new Fiber(function () { echo "in\n"; }))->start(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }); posix_kill(posix_getpid(), SIGUSR1); pcntl_signal_dispatch(); (new Fiber(function () { echo "after\n"; }))->start();
