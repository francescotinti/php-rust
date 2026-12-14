<?php
class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } r(A::$a[0]); $x = [1,2]; $y = $x[0] + $x[1]; r(A::$a[1]); var_dump(A::$a, $y);
