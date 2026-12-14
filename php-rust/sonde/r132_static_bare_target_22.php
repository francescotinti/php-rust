<?php
class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class S { static $s = 1; static function f() { $x = 2; self::$s = &$x; static::$s = 3; return $x; } } t(function() { var_dump(S::f()); });
