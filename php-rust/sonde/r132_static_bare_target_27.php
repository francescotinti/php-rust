<?php
class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class U2 { public static int $n; } t(function() { $x = 4; U2::$n = &$x; var_dump(U2::$n); });
