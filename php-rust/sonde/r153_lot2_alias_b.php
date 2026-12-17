<?php
set_error_handler(function ($n, $s) { echo "[$n] $s\n"; return true; }); class foo {} enum En {} class_alias("foo","en"); class_alias("foo","stdClass"); class_alias("foo","ArrayAccess"); var_dump(class_alias("foo","Bar")); class_alias("En","BAR");
