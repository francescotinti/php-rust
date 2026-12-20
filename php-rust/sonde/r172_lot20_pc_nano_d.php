<?php
pcntl_signal(SIGALRM, function () { echo "alarm\n"; }); pcntl_alarm(1); $r = time_nanosleep(3, 0); var_dump(is_array($r), array_keys($r), $r["seconds"] >= 1); pcntl_signal_dispatch();
