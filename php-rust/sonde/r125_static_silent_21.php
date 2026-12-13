<?php
class C { public static $s = false; public static $z = "0"; } var_dump(isset(C::$s), empty(C::$s), empty(C::$z), C::$s ?? "d", isset(C::$s, C::$z), isset(C::$s, C::$none));
