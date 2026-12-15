<?php
function t() { $n = "x"; $m = "y"; $x = [1]; $r = &$$n[0]; $r = 7; var_dump($x[0]); } t();
