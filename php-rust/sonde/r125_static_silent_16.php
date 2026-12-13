<?php
class C { public static $s; public static $a = []; } C::$s ??= 5; C::$a["k"] ??= 6; var_dump(C::$s, C::$a); C::$s ??= 9; var_dump(C::$s);
