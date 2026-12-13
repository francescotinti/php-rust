<?php
class C { public static $u = 1; public static array $a = []; } C::$u = "x"; C::$a[] = 1; C::$a["k"] = 2; var_dump(C::$u, C::$a);
