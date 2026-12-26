<?php
$f = 1/3; $g = 1e15; $h = 0.1 + 0.2; $k = -2.5e-5;
function show($t) { global $f, $g, $h, $k; echo $t, ': ', $f, ' ', $g, ' ', $h, ' ', $k, ' | ', "$f", ' ', strval($h), ' ', (string) $g, ' ', implode(',', [$f, $k]), ' ', $f . 'x', ' ', print_r($h, true), ' '; var_dump($f, $h); echo json_encode([$f, $h]), ' ', var_export($h, true), ' ', serialize($h), ' ', number_format($f, 4), ' ', sprintf('%s %.3f %g %e', $f, $f, $f, $f), ' ', round($f, 3), ' ', intval($g), "\n"; }
show('default'); foreach ([17, 5, 1, 0, -1, 20, 14, 100] as $p) { var_dump(ini_set('precision', $p)); show("p$p"); }
var_dump(ini_set('precision', -2), ini_get('precision')); show('after -2'); var_dump(ini_set('precision', 'abc')); show('abc'); ini_restore('precision'); show('restored'); var_dump(ini_get('precision'));
ini_set('precision', 3); $v = 1.23456; var_dump($v == '1.23', '1.23456' == $v, $v . '' === '1.23', array_sum([0.1, 0.2]), $v + 0, 7.0, -0.0); $z = 7.0; $w = 1e100; $t = 123456.0; $u = 0.00012345; $r = 999.5; echo $z, ' ', $w, ' ', $t, ' ', $u, ' ', $r, "\n";
