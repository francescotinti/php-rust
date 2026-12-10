<?php
function add(array &$l, $v) { array_push($l, $v); sort($l); return count($l); } $x = [3, 1]; echo add($x, 2), implode(",", $x), "\n"; $r =& $x; rsort($r); echo implode(",", $x), "\n"; array_unshift($r, 0); echo implode(",", $x), "\n"; shuffle($r); echo count($x), "\n"; echo array_shift($r) !== null ? "s" : "n", count($x), "\n";
