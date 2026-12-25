<?php
set_error_handler(function($no, $msg) { echo "[E$no:$msg]"; return true; }); $n = NAN; $i = INF; $m = -INF; var_dump($n == "abc", $n < "abc", json_encode(1.5), var_export($n, true), serialize($n), (int)1.5, in_array("NAN", [$n]), INF . "" . -INF, strlen(1.5)); var_dump($n);
