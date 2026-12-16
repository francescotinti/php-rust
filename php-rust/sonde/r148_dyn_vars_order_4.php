<?php
function f() { for ($i = 0; $i < 40; $i++) { ${"v" . (($i * 7) % 40)} = $i; } echo implode(",", array_keys(array_diff_key(get_defined_vars(), ["F" => 1, "argv" => 1, "argc" => 1]))), "\n"; } f();
