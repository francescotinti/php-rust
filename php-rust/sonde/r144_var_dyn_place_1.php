<?php
function t() { $n = "x"; $m = "y"; $x = ["k" => 1]; var_dump(isset($$n["k"]), isset($$n["z"]), isset($$m["k"]), empty($$n["k"])); } t();
