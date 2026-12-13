<?php
declare(strict_types=1); class C { public float $p = 1; const float K = 1; public static float $s = 2; } var_dump((new C)->p, C::K, C::$s);
