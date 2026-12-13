<?php
$c = "C"; class C { public static int $s = 1; } $c::$s .= "2"; var_dump(C::$s); $c::$s++; var_dump($c::$s); try { $c::$s .= "x"; } catch (TypeError $e) { echo $e->getMessage(); }
