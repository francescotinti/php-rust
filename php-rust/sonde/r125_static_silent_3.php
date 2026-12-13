<?php
$c = "C"; class C { public static $a = ["k" => null, "j" => 1]; } var_dump(isset($c::$a), isset($c::$a["k"]), isset($c::$a["j"]), isset(C::$a["j"]), isset(C::$a["z"]["y"]));
