<?php
$a = []; $a[NAN] = 1; var_dump($a); $c = [7.9 => "x", 3.0 => "y"]; var_dump($c); $c[2.5] = "q"; var_dump(count($c));
