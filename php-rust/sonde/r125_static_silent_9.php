<?php
class C { public static $s = 0; public static $e = []; } var_dump(empty(C::$s), empty(C::$e), empty(C::$nope), empty(C::$e["k"]));
