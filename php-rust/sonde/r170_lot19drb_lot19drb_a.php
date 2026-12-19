<?php
$a = [1, 2, 3]; $f = 'next'; var_dump($f($a), current($a)); $g = 'end'; var_dump($g($a)); $h = 'reset'; var_dump($h($a)); $pv = 'prev'; var_dump($pv($a)); $s = 'sort'; $b = [3, 1]; var_dump($s($b), $b); $p = 'array_push'; var_dump($p($b, 9), $b); $m = 'preg_match'; var_dump($m('/a/', 'a', $mm), $mm); $sh = 'array_shift'; var_dump($sh($b), $b);
