<?php
eval('function s($a, $b = "B") { echo "$a$b\n"; }'); function side($t) { echo "[$t]"; return $t; } s(b: side('2'), a: side('1')); s(...['b' => 'y', 'a' => 'x']); s(side('p'), b: side('q'));
