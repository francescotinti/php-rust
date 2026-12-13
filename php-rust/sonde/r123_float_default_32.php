<?php
const X = 1; trait T { public float $p = X; public static float $s = X; const float K = X; } class C { use T; } var_dump((new C)->p, C::$s, C::K);
