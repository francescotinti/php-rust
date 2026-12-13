<?php
class C { public static bool $b = false; public static int $i = 0; } C::$b = 1; C::$i = true; C::$i -= 0.0; var_dump(C::$b, C::$i); echo --C::$i, C::$i--, C::$i;
