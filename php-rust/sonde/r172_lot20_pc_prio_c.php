<?php
foreach ([[0], [0, null], [0, 999999], [0, 0, 77], [0, 5, PRIO_DARWIN_THREAD], [7, 0, PRIO_DARWIN_THREAD], [-10]] as $a) { try { var_dump(pcntl_setpriority(...$a)); var_dump(pcntl_get_last_error()); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
