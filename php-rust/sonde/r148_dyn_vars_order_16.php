<?php
function f() { extract(["a" => 1, "b" => 2, "c" => 3, "d" => 4]); unset($b); echo implode(",", array_keys(array_diff_key(get_defined_vars(), ["F" => 1, "argv" => 1, "argc" => 1]))), "\n"; $n = "b"; $$n = 5; echo implode(",", array_keys(array_diff_key(get_defined_vars(), ["F" => 1, "argv" => 1, "argc" => 1]))), "\n"; } f();
