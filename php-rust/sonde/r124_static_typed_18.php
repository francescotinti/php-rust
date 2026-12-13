<?php
declare(strict_types=1); class C { public static float|string $s = "a"; public static float $f = 1.0; } C::$s = 5; C::$f = 5; var_dump(C::$s, C::$f);
