<?php
function t() { $n = "x"; $m = "y"; $x = ["k" => 1, "j" => 2]; unset($$n["k"]); var_dump($x); unset($$m["k"]); var_dump(isset($y)); } t();
