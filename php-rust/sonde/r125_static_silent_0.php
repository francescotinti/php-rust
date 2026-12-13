<?php
class C { public static $s; public static $t = 0; } var_dump(isset(C::$s), isset(C::$t), isset(C::$nope));
