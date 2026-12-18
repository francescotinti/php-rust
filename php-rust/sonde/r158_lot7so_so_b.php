<?php
set_error_handler(function ($n, $e) { echo "[$n] $e\n"; }); $s = "1"; $s["2a"] = 1; var_dump($s); $s[" 1"] = "x"; var_dump($s); $s["1 "] = "y"; var_dump($s); foreach (["a", "1.5", ""] as $k) { try { $s[$k] = "z"; } catch (TypeError $e) { echo $e->getMessage(), "\n"; } } $s[1.7] = "f"; $s[true] = "t"; $s[null] = "n"; var_dump($s); $t = "abc"; $t["1"] = "Q"; $t["-1"] = "Z"; var_dump($t);
