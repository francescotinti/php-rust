<?php
$c = "C"; class C { public static int $s = 1; } $c::$s = "9"; var_dump(C::$s); try { $c::$s = []; } catch (TypeError $e) { echo $e->getMessage(); }
