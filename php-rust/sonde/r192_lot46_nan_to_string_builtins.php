<?php
set_error_handler(function($no, $msg) { echo "[E$no:$msg]"; return true; }); $n = NAN; $i = INF; $m = -INF; var_dump(implode(",", [$n, 1]), strval($n), (string)$n, sprintf("%s", $n), vsprintf("%s|%s", [$n, $n]), str_contains("NAN", $n), trim($n), strcmp($n, "NAN"), array_unique([$n, $n, "NAN"]), is_numeric("$n")); printf("%s", $n); print_r($n);
