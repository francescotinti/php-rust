<?php
function t() { $n = "x"; $m = "y"; foreach ([1, 2] as $$n) { } var_dump($x); foreach (["a" => 1] as $$m => $$n) { } var_dump($y, $x); } t();
