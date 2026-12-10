<?php
set_error_handler(function($n, $s) { echo "[$s]"; return true; }); function bv($a, $b = 0) { return 1; } class N { function m($a, $b = 0) { return 2; } } $f = 'bv'; $f(b: $u1, a: 1); $f(a: $u3); (new N)->m(b: $u4, a: 1); function side() { echo "<side>"; return 1; } (new N)->m(a: $u5['k'], b: side()); $v = 1; var_dump($f(a: $v, b: $v = 9), $v);
