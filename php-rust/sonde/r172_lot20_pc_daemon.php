<?php
pcntl_async_signals(true); $n = 0; pcntl_signal(SIGCHLD, function ($s, $i) use (&$n) { $n++; echo "chld ", $i["status"], "\n"; }); $p = pcntl_fork(); if ($p === 0) { exit(4); } while (!$n) { sleep(1); } pcntl_waitpid($p, $s); var_dump(pcntl_wexitstatus($s));
