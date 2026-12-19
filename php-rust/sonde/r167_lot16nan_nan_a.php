<?php
set_error_handler(function($n, $s){ echo "[$n] $s\n"; return true; }); function f(string $s){ var_dump($s); } $x = sqrt(-1); f($x); f(1.5); class P { public string $p; } $o = new P; $o->p = $x; var_dump($o->p);
