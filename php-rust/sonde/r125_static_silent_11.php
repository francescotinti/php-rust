<?php
class C { public static $s = 1; } unset($x); var_dump(isset(C::$s) ? "a" : "b"); $f = fn() => isset(C::$s); var_dump($f());
