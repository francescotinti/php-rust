<?php
interface Vi { const A = 1; const B = self::A * 2; function f($x = self::B, array $y = [self::A => "a"]); } abstract class Vj { abstract function g($a = PHP_INT_MAX, ...$rest); const T = true && false || null; const S = "a" "b" === 1; }
echo "Done\n";
