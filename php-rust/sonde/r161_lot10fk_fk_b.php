<?php
$a = [INF => 1, 2.0 => 2]; var_dump($a); $b = [0 => "z"]; echo $b[1e30], "|\n"; var_dump($b[-INF]);
