<?php
class T { public static int $i = 1; public static ?string $s = null; public static int|float $u = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class F2 { public static array $a = [1]; } t(function() { $r = &F2::$a; $r = 5; var_dump(F2::$a); });
