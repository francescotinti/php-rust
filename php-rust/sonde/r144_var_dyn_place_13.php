<?php
function t() { $n = "x"; $m = "y"; $x = ["k" => 1]; $$n["k"]++; var_dump($x["k"]); } t();
