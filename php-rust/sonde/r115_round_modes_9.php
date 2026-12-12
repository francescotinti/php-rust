<?php
foreach (RoundingMode::cases() as $m) { foreach ([2.5,-2.5,3.5,-3.5,1.955,5.055,5.045,1.005,0.285,1241757,-0.5,0.5,1.45,2.675,1e20,0.1+0.7,123456.789,-1.5,9.999,4.5e-5,1,15,PHP_INT_MAX,NAN,INF,0.0,-0.0] as $v) foreach ([0, 2, -1] as $p) { $r = round($v, $p, $m); echo is_nan($r) ? "nan" : var_export($r, true), " "; } echo "\n"; }
