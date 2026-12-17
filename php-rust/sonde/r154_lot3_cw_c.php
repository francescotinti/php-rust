<?php
function test($a = [], $b) {} function t2(?int $a = null, $b) {} function t3(int $a = null, $b) {} function t4($a = 1, $b = 2, $c) {} $f = function ($x = 1, $y) {}; class K { function m($a = 1, $b) {} } function t5(int|null $a = null, $b) {} function t6(mixed $a = null, $b) {} echo "ok\n";
