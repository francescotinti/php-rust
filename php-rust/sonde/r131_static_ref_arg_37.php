<?php
class T { public static int $i = 1; public static ?string $s = null; public static int|float $u = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } function w(&$v) { $v = "x"; } t(function() { w(T::$i); var_dump(T::$i); });
