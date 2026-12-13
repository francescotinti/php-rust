<?php
class C { private static $p = 1; public static $s; public static $a = ["j" => 1]; } var_dump(C::$nope ?? "d", C::$p ?? "d", C::$s ?? "d", C::$a["j"] ?? "d", C::$a["z"]["y"] ?? "d");
