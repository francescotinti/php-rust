<?php
set_error_handler(function($no, $msg) { echo "[E$no:$msg]"; return true; }); $n = NAN; $i = INF; $m = -INF; var_dump(number_format($n), number_format($i), number_format($m), number_format($n, 2), number_format($i, 2, ',', '.'), number_format(-0.4), number_format(1234.5, 1));
