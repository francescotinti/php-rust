<?php
function t() { $n = "x"; $m = "y"; [$$n, $$m] = [4, 5]; var_dump($x, $y); ["k" => $$n] = ["k" => 9]; var_dump($x); list(, $$n) = [1, 2]; var_dump($x); } t();
