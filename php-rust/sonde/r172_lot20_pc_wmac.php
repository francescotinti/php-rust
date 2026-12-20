<?php
foreach ([0, 256, 9, 0x7f, 0x137f, 0xff00, 0x8b, -1, 0x13 << 8 | 0x7f] as $s) echo $s, ": ", (int)pcntl_wifexited($s), (int)pcntl_wifsignaled($s), (int)pcntl_wifstopped($s), (int)pcntl_wifcontinued($s), " ", pcntl_wexitstatus($s), " ", pcntl_wtermsig($s), " ", pcntl_wstopsig($s), "\n";
