<?php
function outer() { $c = function (int $a = null) { return fn(string $s = null) => 1; }; return $c; } class K { function m() { return function ($a = 1, $b) {}; } } echo "ok\n";
