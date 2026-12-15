<?php
function t() { $n = "x"; $m = "y"; foreach (["x", "y", "x"] as $k) { $$k[] = 1; $$k[0]++; } var_dump($x, $y); $i = 0; while (!isset($$n[3])) { $$n[] = $i++; } var_dump(count($x)); } t();
