<?php
$c = "C"; $n = "s"; class C { public static int $s = 1; } $c::$$n = "9"; var_dump(C::$s); try { C::$$n = null; } catch (TypeError $e) { echo $e->getMessage(); }
