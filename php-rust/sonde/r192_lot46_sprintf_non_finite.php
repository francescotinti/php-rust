<?php
set_error_handler(function($no, $msg) { echo "[E$no:$msg]"; return true; }); $n = NAN; $i = INF; $m = -INF; foreach (['%e','%E','%.2e','%10e','%-10e|','%+e','%f','%F','%.1f','%5.1f','%05e','%e%%','%g','%G'] as $f) { echo $f, ' => ', sprintf($f, $n), ' ', sprintf($f, $i), ' ', sprintf($f, $m), "\n"; }
