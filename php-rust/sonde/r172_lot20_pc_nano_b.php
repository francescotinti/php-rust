<?php
foreach ([[-1, 0], [0, -1], [0, 1000000000], [0, 2000000000]] as [$s, $n]) { try { var_dump(time_nanosleep($s, $n)); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
