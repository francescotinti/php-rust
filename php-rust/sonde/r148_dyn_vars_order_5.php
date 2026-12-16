<?php
function f() { extract(["zz" => 1, "aa" => 2, "mm" => 3, "bb" => 4, "yy" => 5, "cc" => 6]); echo implode(",", array_keys(array_diff_key(get_defined_vars(), ["F" => 1, "argv" => 1, "argc" => 1]))), "\n"; } f();
