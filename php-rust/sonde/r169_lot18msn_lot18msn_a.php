<?php
$a = [3, 1, 2]; $b = ["c", "a", "b"]; var_dump(call_user_func_array("array_multisort", [&$a, &$b]), $a, $b); $c = [2, 1]; var_dump(call_user_func_array("array_multisort", [$c]), $c);
