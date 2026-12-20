<?php
$p = pcntl_fork(); if ($p === 0) { posix_kill(posix_getpid(), SIGSTOP); exit(0); } pcntl_waitpid($p, $st, WUNTRACED); var_dump(pcntl_wifstopped($st), pcntl_wstopsig($st) === SIGSTOP); posix_kill($p, SIGCONT); pcntl_waitpid($p, $st); var_dump(pcntl_wifexited($st));
