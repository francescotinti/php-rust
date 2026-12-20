<?php
foreach ([[999999], [0, 77], [5, PRIO_DARWIN_THREAD], [-5, PRIO_USER]] as $a) { try { var_dump(pcntl_getpriority(...$a)); var_dump(pcntl_get_last_error()); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
