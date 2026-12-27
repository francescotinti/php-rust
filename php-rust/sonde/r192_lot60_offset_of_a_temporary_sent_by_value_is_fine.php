<?php
$v = fn($x) => $x; var_dump($v([0, 1][1])); $w = "strlen"; var_dump($w("abc"[0])); $u = function($a, &$b) { $b = $a; }; $u([7][0], $z); var_dump($z);
