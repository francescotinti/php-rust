<?php
$s = "abcdef"; var_dump(isset($s[3.141592653589793]), $s[1.5] ?? 'x'); $a = [1,2,3,4]; var_dump($a[M_PI], isset($a[1.25]));
$a[2.718281828459045] = 9; $m = 2.000000000000001; $n = 1.9999999999999998; $q = 0.1234567890123456789; var_dump(7 % $m, 1 << 1.1, ~$n, 1 | $q);
function ti(int $i) { return $i; } try { ti(1.123456789012345678); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } var_dump(chr(65.123456789012345), str_repeat("a", $m));
$b = []; $b[1e20] = 1; $b[-1.5e-10] = 2; var_dump($b); $big = 1.2345678901234567e30; var_dump((int) 1e25, $big % 3, 1.5 % 2, 3.7 | 0);
