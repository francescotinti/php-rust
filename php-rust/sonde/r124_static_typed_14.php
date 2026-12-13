<?php
class C { static float $s = 0; static function f() { self::$s = 3; static::$s += 1; return self::$s; } } var_dump(C::f());
