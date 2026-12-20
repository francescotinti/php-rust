<?php
var_dump(pcntl_wait($st), $st, pcntl_get_last_error(), pcntl_errno() === PCNTL_ECHILD, pcntl_strerror(pcntl_get_last_error())); var_dump(pcntl_waitpid(-1, $s2, WNOHANG, $ru), $s2, $ru);
