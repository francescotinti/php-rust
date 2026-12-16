<?php
$c = function () { ${"z1"} = 1; ${"a1"} = 2; ${"m1"} = 3; echo implode(",", array_keys(array_diff_key(get_defined_vars(), ["F" => 1, "argv" => 1, "argc" => 1]))), "\n"; }; $c();
