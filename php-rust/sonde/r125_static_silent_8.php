<?php
class C { public static $s = 1; private static $p = 2; static function f() { return [isset(C::$p), isset(self::$p), isset(static::$s)]; } } var_dump(C::f());
