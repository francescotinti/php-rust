<?php
class A { function m() { return 1; } function t() { return (function() { return A::m() + self::m() + static::m(); })(); } } var_dump((new A)->t());
