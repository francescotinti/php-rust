<?php
class A { static function s() { return "s"; } function m() { return self::s() . static::s() . A::s(); } } var_dump((new A)->m(), A::s());
