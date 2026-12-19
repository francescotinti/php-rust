<?php
set_error_handler(function ($n, $m) { echo "W: $m\n"; return true; }); foreach (["abc", "1X", "1KK", "0x", "0x 0", "0z1", "99999999999999999999", "9223372036854775807K", "1.5M", "-", "0b-0", "1\x01K", "0x0x1", "08", "1 2 k"] as $q) { var_dump(ini_parse_quantity($q)); }
