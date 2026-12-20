<?php
foreach ([0, 1, 10, 4, 9999] as $e) echo pcntl_strerror($e), "\n"; var_dump(pcntl_get_last_error(), pcntl_errno());
