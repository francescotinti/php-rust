<?php
class A { public static int $x; public static ?int $n; public static array $a; public static ?array $na; public static string $s; public static int|array $ia; public static $u; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } A::$a = []; t(function() { A::$a["k"] = 1; A::$a["k"]++; A::$a["k"] .= "z"; var_dump(A::$a); });
