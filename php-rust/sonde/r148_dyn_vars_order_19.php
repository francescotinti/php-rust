<?php
function f() { $a = []; parse_str("zz=1&aa=2&mm=3", $a); extract($a); echo implode(",", array_keys(array_diff_key(get_defined_vars(), ["F" => 1, "argv" => 1, "argc" => 1]))), "\n"; } f();
