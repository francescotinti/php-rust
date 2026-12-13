<?php
class P { protected static $q = 2; private static $r = 3; } class C extends P { static function f() { return [isset(P::$q), isset(P::$r), isset(static::$q), parent::$r ?? "d"]; } } var_dump(C::f());
