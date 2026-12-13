<?php
class C { public static $s = 1; } var_dump(isset(C::$s, C::$nope), isset($u, C::$s), !isset(C::$s));
