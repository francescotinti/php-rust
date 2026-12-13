<?php
class C { public static int|string $s = 1; public static bool $b = false; } C::$s = 1.5; C::$b = "x"; var_dump(C::$s, C::$b);
