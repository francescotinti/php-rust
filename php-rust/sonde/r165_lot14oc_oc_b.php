<?php
$a = [PHP_INT_MAX - 1 => 1, 2]; var_dump($a); $b = [5 => 1, 2, "k" => 3, 4]; var_dump($b); const K = [PHP_INT_MAX => 1]; var_dump(K); class C { const X = [PHP_INT_MAX => 42, "foo"]; } try { var_dump(C::X); } catch (Error $e) { echo $e->getMessage(), "\n"; } echo "end\n";
