<?php
$a = [1, 2]; var_dump(call_user_func('next', $a)); var_dump(current($a)); $c = next(...); var_dump($c($a), current($a)); $b = [3, 1, 2]; var_dump(call_user_func_array('sort', [&$b]), $b); var_dump(call_user_func('sort', $b)); $u = 'usort'; $u($b, fn($x, $y) => $y <=> $x); var_dump($b); $w = 'array_walk'; $w($b, function (&$v, $k) { $v *= 2; }); var_dump($b);
