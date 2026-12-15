<?php
function t() { $n = "x"; $m = "y"; $x = "a"; $$n++; var_dump($x); $x = 1.5; $$n++; var_dump($x); } t();
