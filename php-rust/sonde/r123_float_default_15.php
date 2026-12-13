<?php
class C { const X = 1; public static float $p = self::X; public float $q = self::X * 2; } var_dump(C::$p, (new C)->q);
