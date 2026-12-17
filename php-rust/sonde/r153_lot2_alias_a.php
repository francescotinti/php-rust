<?php
set_error_handler(function ($n, $s) { echo "[$n] $s\n"; return true; }); class foo {} interface b {} var_dump(class_alias("foo","FOO")); var_dump(class_alias("foo","b")); var_dump(class_alias("b","Zed")); class_alias("b","ZED"); class_alias("foo", "\\Zed");
