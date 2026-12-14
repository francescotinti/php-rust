<?php
class A { public static $u = 1; public static array $a = [3,1]; public static ?int $n = null; static function m(&$v) { $v = 7; } } function r(&$v) { $v = 9; } function ra(array &$v) { $v[] = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } function ka(&$v) { $GLOBALS["g"] = &$v; } ka(A::$u); $g = 42; var_dump(A::$u);
