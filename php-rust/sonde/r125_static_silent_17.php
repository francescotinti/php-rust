<?php
class C { private static $p = 1; static function f() { return [isset(C::$p), C::$p ?? "d", empty(C::$p), (fn() => isset(self::$p))()]; } } var_dump(C::f(), isset(C::$p));
