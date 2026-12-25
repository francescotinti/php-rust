<?php
$a = [9 => 'nine']; $f = 9.5; $big = 1e30; var_dump(array_key_exists($f, $a), array_key_exists(9.0, $a), array_key_exists($big, $a)); unset($a[$f]); var_dump($a); $b = [[1 => 1]]; $g = 1.7; unset($b[0][$g]); var_dump($b, isset($b[0][$g]));
