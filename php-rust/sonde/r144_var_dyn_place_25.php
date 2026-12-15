<?php
function t() { $n = "x"; $m = "y"; $x = ["a" => ["b" => 1]]; $k = "a"; var_dump(isset($$n[$k]["b"])); $$n[$k]["c"] = $$n[$k]["b"] + 1; var_dump($x); $$n[$$n[$k]["b"]] = 1; var_dump(count($x)); } t();
