<?php
function bar($a = 1, $b = 2) { return "$a-$b"; }
echo eval('return bar(b: 5);'), "\n"; eval('echo bar(b: 6, a: 0), "\n"; echo \\bar(b: 7), "\n"; $f = "bar"; echo $f(b: 8), "\n";'); echo "after\n";
