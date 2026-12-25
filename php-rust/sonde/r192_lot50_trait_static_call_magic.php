<?php
set_error_handler(function ($n, $m) { throw new ErrorException($m); });
trait Foo { public static function __callStatic($m, $a) { var_dump($m); } }
try { Foo::bar(); } catch (ErrorException $e) { echo $e->getMessage(), "\n"; }
restore_error_handler();
set_error_handler(function ($n, $m) { echo "[$n:$m]\n"; return true; });
Foo::baz();

