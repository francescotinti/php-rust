<?php
function sw(&$a, &$b) { [$a, $b] = [$b, $a]; } $n = "x"; $m = "y"; $x = 1; $y = 2; sw($$n, $$m); echo $x, $y, "\n";
