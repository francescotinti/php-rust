<?php
$p = pcntl_fork(); if ($p === 0) { posix_kill(posix_getpid(), SIGKILL); sleep(5); exit(0); } $r = pcntl_wait($st, 0, $ru); var_dump($r === $p, pcntl_wifexited($st), pcntl_wifsignaled($st), pcntl_wtermsig($st), $st, array_keys($ru), count($ru));
