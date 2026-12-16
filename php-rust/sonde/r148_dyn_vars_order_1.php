<?php
function f() { foreach (["zeta", "alpha", "mid", "b1", "a9", "q", "kk", "x0"] as $i => $n) { $$n = $i; } echo implode(",", array_keys(array_diff_key(get_defined_vars(), ["F" => 1, "argv" => 1, "argc" => 1]))), "\n"; } f();
