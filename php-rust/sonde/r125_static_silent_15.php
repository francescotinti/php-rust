<?php
class C { public static $s = 1; } function f() { echo "f"; return "C"; } function n() { echo "n"; return "s"; } var_dump(isset(f()::$s), f()::$s ?? 0, isset(C::${n()}), C::${n()} ?? 0, empty(f()::${n()}));
