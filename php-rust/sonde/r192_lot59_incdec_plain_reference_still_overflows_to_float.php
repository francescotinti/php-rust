<?php
$n = PHP_INT_MAX; $r = &$n; $r++; var_dump($n); $m = PHP_INT_MIN; $s = &$m; $s--; var_dump($m); class C { public $p = PHP_INT_MAX; public ?float $f = null; } $c = new C; $x = &$c->p; $x++; var_dump($c->p);
