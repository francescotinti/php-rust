<?php
pcntl_async_signals(true); $n = 0; pcntl_signal(SIGUSR1, function () use (&$n) { $n++; }); for ($i = 0; $i < 3; $i++) posix_kill(posix_getpid(), SIGUSR1); var_dump($n); var_dump(posix_kill(posix_getpid(), 0));
