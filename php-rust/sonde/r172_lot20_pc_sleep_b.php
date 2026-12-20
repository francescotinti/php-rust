<?php
pcntl_async_signals(true); pcntl_signal(SIGALRM, function ($s) { echo "alarm $s\n"; }); pcntl_alarm(1); $t = microtime(true); $r = sleep(4); echo "rem ", $r, " ", microtime(true) - $t < 2.5 ? "short" : "long", "\n";
