<?php
class T { public static int $i = 1; public static ?string $s = null; public static int|float $u = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } function fl2(float &$x) { return $x; } t(function() { var_dump(fl2(T::$u), T::$u); });
