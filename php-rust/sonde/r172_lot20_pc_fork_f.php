<?php
ob_start(); echo "buf\n"; $p = pcntl_fork(); if ($p) { pcntl_waitpid($p, $s); echo "parent\n"; } else { echo "child\n"; exit(0); }
