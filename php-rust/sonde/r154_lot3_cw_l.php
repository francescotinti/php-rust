<?php
set_error_handler(function ($n, $s) { echo "[$n] $s\n"; return true; }); class A {} var_dump(class_alias("A", "_")); var_dump(class_alias("A", "_"));
