<?php
$f = function ($a = 1, $b = [self::class], $c = new stdClass, $d = PHP_EOL) { return $a; }; $g = fn($a = E_ALL | E_STRICT, $b = null ?? 1) => $a; echo $f(), $g() > 0;
echo "Done\n";
