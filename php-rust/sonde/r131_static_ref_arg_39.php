<?php
class T { public static int $i = 1; public static ?string $s = null; public static int|float $u = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class F { public static array $a = [1,2]; } t(function() { foreach (F::$a as &$v) { $v = "s"; } var_dump(F::$a); });
