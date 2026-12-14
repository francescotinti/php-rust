<?php
class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class B extends A {} t(function() { $x = 5; B::$u = &$x; $x = 6; var_dump(A::$u, B::$u); });
