<?php
set_error_handler(function($no, $msg) { echo "[E$no:$msg]"; return true; }); $n = NAN; $i = INF; $m = -INF; var_dump(array_flip([$n, 1.5, true, null, "a", 3]), array_flip(["x" => 1, "y" => "1"]));
