<?php
class T { public static int $i = 1; public static ?string $s = null; public static int|float $u = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } function w2(&$v) { $v = "9"; } t(function() { w2(T::$i); var_dump(T::$i); });
