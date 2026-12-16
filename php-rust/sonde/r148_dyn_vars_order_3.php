<?php
function f() { extract(["zz" => 1, "aa" => 2]); extract(["mm" => 3, "aa" => 9, "bb" => 4]); echo implode(",", array_keys(array_diff_key(get_defined_vars(), ["F" => 1, "argv" => 1, "argc" => 1]))), "\n"; var_dump($aa); } f();
