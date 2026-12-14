<?php
class T { public static int $i = 1; public static ?string $s = null; public static int|float $u = 1; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $r = &T::$i; unset($r); T::$i = 3; var_dump(T::$i); });
