<?php
function f() { static $n = 0; return ++$n; } const X = 7; class C { public float $p = X; } for ($i = 0; $i < 3; $i++) { $o = new C; } var_dump($o->p, f());
