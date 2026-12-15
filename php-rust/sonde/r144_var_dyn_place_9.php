<?php
function t() { $n = "x"; $m = "y"; $v = 5; $$n = &$v; $v = 6; var_dump($x); $x = 7; var_dump($v); } t();
