<?php
class C { public static $s = 1; } function f() { return isset(C::$s) && isset(\C::$s); } var_dump(f()); if (isset(C::$s)) echo "y";
