<?php
foreach ([0, 1, 2, 13, 22, 9999, -1] as $e) echo posix_strerror($e), "\n"; var_dump(posix_get_last_error());
