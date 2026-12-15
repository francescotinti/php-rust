<?php
function t() { $n = "x"; $m = "y"; $x = ["k" => 1]; $$n["k"] += 5; $$n["s"] .= "t"; var_dump($x); } t();
