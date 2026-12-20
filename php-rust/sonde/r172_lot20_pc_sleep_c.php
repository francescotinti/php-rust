<?php
pcntl_signal(SIGALRM, function ($s) { echo "alarm $s\n"; }); pcntl_alarm(1); $r = sleep(3); echo "rem $r\n"; pcntl_signal_dispatch(); echo "end\n";
