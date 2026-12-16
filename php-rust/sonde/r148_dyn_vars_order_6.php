<?php
function f() { foreach (["p", "q", "r", "s"] as $n) { $$n = 1; } $n2 = "q"; unset($$n2); echo implode(",", array_keys(array_diff_key(get_defined_vars(), ["F" => 1, "argv" => 1, "argc" => 1]))), "\n"; $$n2 = 2; echo implode(",", array_keys(array_diff_key(get_defined_vars(), ["F" => 1, "argv" => 1, "argc" => 1]))), "\n"; } f();
