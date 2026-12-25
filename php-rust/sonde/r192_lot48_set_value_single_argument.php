<?php
class P { public $a; public static $sa = 1; } set_error_handler(function($n, $m) { echo "[$n:$m]\n"; return true; }); $p = new ReflectionProperty('P', 'sa'); $p->setValue(9); var_dump(P::$sa); $p->setValue(null, 10); var_dump(P::$sa);
try { (new ReflectionProperty('P', 'a'))->setValue(5); } catch (Throwable $e) { echo get_class($e), ':', $e->getMessage(), "\n"; }
