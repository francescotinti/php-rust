<?php
function t() { $n = "x"; $m = "y"; $x = 1; $r = &$$n; $r = 11; var_dump($x); $q = &$$m; var_dump($y); $q = 2; var_dump($y); } t();
