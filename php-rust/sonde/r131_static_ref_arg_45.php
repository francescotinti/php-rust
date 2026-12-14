<?php
class T { public static int $i = 1; public static ?string $s = null; public static int|float $u = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class F3 { public static array $a = [2,1]; } t(function() { sort(F3::$a); var_dump(F3::$a); $r = &F3::$a; $r[] = 3; var_dump(count(F3::$a)); });
