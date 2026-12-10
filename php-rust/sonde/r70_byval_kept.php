<?php
function byv($a, ...$rest) { $a[] = 1; $rest[0] = 'changed'; return count($a); } $x = [0]; $y = 'keep'; $f = 'byv'; var_dump($f($x, $y, ...[])); var_dump($x, $y); $z = $x; $w = fn($p, ...$q) => $p; $r = $w($z, ...[]); $r[] = 5; var_dump(count($z));
