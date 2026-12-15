<?php
function t() { $n = "x"; $m = "y"; $x = 1; $$n++; ++$$n; var_dump($x, $$n--, --$$n, $x); } t();
