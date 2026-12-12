<?php
foreach ([1e30, -1e30, 1.5e33, 123456789e25, 7e24, 5e24, -5e24] as $v) foreach ([-25, -30, 25] as $p) foreach ([1, 3, 5] as $m) echo var_export(round($v, $p, $m), true), " "; echo "\n"; foreach ([1.5e-26, 2.5e-25, 1e-30] as $v) foreach ([25, 26, 30] as $p) echo var_export(round($v, $p), true), " ";
