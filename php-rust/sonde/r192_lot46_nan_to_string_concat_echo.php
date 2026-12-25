<?php
set_error_handler(function($no, $msg) { echo "[E$no:$msg]"; return true; }); $n = NAN; $i = INF; $m = -INF; echo $n, "|"; print $n; $s = "a" . $n; $s .= $n; $t = "v=$n"; $a = [$n]; $u = "v={$a[0]}"; echo "\n", $s, $t, $u, $n . $n, $n . 1.5, "\n";
