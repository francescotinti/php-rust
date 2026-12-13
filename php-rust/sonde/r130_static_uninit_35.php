<?php
class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $c = "A"; $c::$a[] = 1; var_dump(A::$a); });
