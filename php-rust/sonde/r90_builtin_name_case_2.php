<?php
$f = "Str_Repeat"; echo $f("ab", 2), "|", call_user_func_array("STRTOUPPER", ["x"]), "|", implode(",", array_map("\\UCFIRST", ["a", "b"])), "|", var_export(function_exists("Array_Map"), true), "|", var_export(is_callable("NoSuchFn"), true);
