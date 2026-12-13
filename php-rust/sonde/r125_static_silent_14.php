<?php
$c = "C"; $n = "s"; class C { public static $s = 1; } var_dump($c::$s ?? "d", C::$$n ?? "d", C::${"zz"} ?? "d", $c::$zz ?? "d");
