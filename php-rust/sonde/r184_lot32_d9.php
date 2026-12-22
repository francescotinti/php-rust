<?php
function t(){ $f = "strlen"; return $f("abc"); } var_dump(t()); var_dump(array_map("strtoupper", ["a"]), call_user_func("count", [1,2]));
