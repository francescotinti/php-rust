<?php
$o = new stdClass; $o->q = [3, 1, 2]; echo array_pop($o->q), array_shift($o->q), count($o->q), "\n"; $m = ["x" => ["b" => 2, "a" => 1]]; ksort($m["x"]); echo implode(",", array_keys($m["x"])), "\n"; $n = [[5, 4]]; $ref =& $n[0]; sort($n[0]); echo implode(",", $ref), "\n"; array_splice($o->q, 0, 1, [7, 8]); echo implode(",", $o->q), "\n"; preg_match("/b/", "abc", $o->m); echo $o->m[0], "\n";
