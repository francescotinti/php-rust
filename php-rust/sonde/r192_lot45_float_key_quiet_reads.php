<?php
$a = [9 => 'nine', 0 => 'z']; $f = 9.5; $big = 1e30; $n = NAN; echo $a[$f] ?? 'D', "\n"; var_dump(isset($a[$f]), empty($a[$f]), isset($a[9.0]), isset($a[$big]), isset($a[$n]), $a[$big] ?? 'D');
