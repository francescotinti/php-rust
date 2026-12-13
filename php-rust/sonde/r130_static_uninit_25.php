<?php
class A { public static int $x; public static ?int $n; public static array $a; public static $u; public static string $s; static function g() { return static::$x; } static function h() { return self::$n; } } class B extends A {} function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { foreach (A::$a as $v) {} echo "ok\n"; });
