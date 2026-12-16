<?php
function two($a, $b) { return $b; } $x = "X"; $y = "Y"; $n = "x"; var_dump(two($n = "y", $$n));
