<?php
set_error_handler(function ($n, $m) { echo "W: ", str_replace("\n", "|", $m), "\n"; return true; }); foreach (["a = yes sir", "a = b=c", "a[b][c] = 1", "a = (\n", "a = \"open\n", "= v", "[open\na=1", "a & b = 1", "a = \${X\n", "a = b &\n"] as $ini) { var_dump(parse_ini_string($ini)); } var_dump(parse_ini_string("a=1", false, 9), parse_ini_string(""));
