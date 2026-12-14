<?php
class A { public static $u = 1; public static $v = 2; public static int $i = 3; public static array $a = [1]; } function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $o = new stdClass; $o->p = 1; A::$u = &$o->p; A::$u = 9; var_dump($o->p); });
