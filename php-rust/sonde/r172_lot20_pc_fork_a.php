<?php
$p = pcntl_fork(); if ($p === 0) { echo "child\n"; exit(7); } $r = pcntl_waitpid($p, $st); var_dump($r === $p, pcntl_wifexited($st), pcntl_wexitstatus($st), pcntl_wifsignaled($st), pcntl_wifstopped($st), $st);
