<?php
$ss = 'sscanf'; var_dump($ss("12 ab", "%d %s", $i, $w), $i, $w, $ss("7 x", "%d %s")); $am = 'array_multisort'; $z = [2, 1]; $am($z); var_dump($z); $ex = 'exec'; $ex('echo hi', $out, $rc); var_dump($out, $rc); $ic = 'is_callable'; var_dump($ic('strlen', false, $cn), $cn); $pr = 'preg_replace'; var_dump($pr('/a/', 'b', 'aa', -1, $cnt), $cnt, $pr('/a/', 'b', 'aa'));
