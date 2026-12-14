<?php
class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $r = &A::$u; $x = 5; A::$u = &$x; $r = 77; var_dump(A::$u, $x, $r); });
