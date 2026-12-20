<?php
echo "before\n"; $p = pcntl_fork(); if ($p) { pcntl_waitpid($p, $s); echo "parent ", pcntl_wexitstatus($s), "\n"; } else { echo "child\n"; exit(0); }
