<?php
pcntl_signal(SIGUSR1, function () { throw new Exception("from handler"); }); posix_kill(posix_getpid(), SIGUSR1); try { pcntl_signal_dispatch(); } catch (Exception $e) { echo $e->getMessage(), "\n"; } $f = new Fiber(function () { echo Fiber::suspend(5), "\n"; }); echo $f->start(), "\n"; $f->resume("r");
