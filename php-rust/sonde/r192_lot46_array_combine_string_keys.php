<?php
set_error_handler(function($no, $msg) { echo "[E$no:$msg]"; return true; }); $n = NAN; $i = INF; $m = -INF; var_dump(array_combine([$n, 1.5, true, null, "a", "7", 2], [1, 2, 3, 4, 5, 6, 7]));
