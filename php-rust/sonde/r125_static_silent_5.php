<?php
$n = "s"; class C { public static $s = 1; } var_dump(isset(C::$$n), isset(C::${"zz"}));
