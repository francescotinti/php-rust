<?php
$f = "pcntl_waitpid"; $p = pcntl_fork(); if (!$p) exit(2); $w = "pcntl_wexitstatus"; pcntl_waitpid($p, $st); var_dump($w($st));
