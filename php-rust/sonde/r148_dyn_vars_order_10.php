<?php
function f() { static $s = 1; ${"zz"} = 1; ${"aa"} = 2; echo implode(",", array_keys(array_diff_key(get_defined_vars(), ["F" => 1, "argv" => 1, "argc" => 1]))), "\n"; } f(); f();
