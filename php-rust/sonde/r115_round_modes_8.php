<?php
foreach ([1,2,3,4] as $m) { foreach ([2.5,-2.5,3.5,-3.5,1.955,5.055,5.045,1.005,0.285,1241757,-0.5,0.5,1.45,2.675,1e20,0.1+0.7,123456.789,-1.5,9.999,4.5e-5,1,15,PHP_INT_MAX,NAN,INF,0.0,-0.0] as $v) echo json_encode(round($v, -25, $m), JSON_PARTIAL_OUTPUT_ON_ERROR), is_nan(round($v, -25, $m)) ? "nan" : "", " "; echo "\n"; }
