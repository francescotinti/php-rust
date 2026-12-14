<?php
class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class U { public static int $n; } t(function() { [U::$n] = [4]; var_dump(U::$n); });
