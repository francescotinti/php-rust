<?php
$p = pcntl_fork(); if ($p === 0) { exit(3); } var_dump(pcntl_waitid(P_PID, $p, $info, WEXITED)); unset($info["uid"]); var_dump($info["pid"] === $p); unset($info["pid"]); var_dump($info); var_dump(pcntl_waitid(P_PID, $p, $i2), pcntl_get_last_error());
