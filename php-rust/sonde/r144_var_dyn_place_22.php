<?php
function th() { throw new Exception("t"); } function t() { $n = "x"; $m = "y"; $x = [1]; try { $$n["k"] = th(); } catch (Exception $e) { echo "c\n"; } $q = [[5]][0][0]; [$a1, $b1] = [1, 2]; var_dump($x, $q); } t();
