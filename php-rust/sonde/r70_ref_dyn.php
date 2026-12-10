<?php
function r(&$x, $inc = 1) { $x += $inc; } $v = 1; r(inc: 5, x: $v); echo $v, "\n"; $f = 'r'; $f(inc: 2, x: $v); echo $v, "\n"; $c = function(&$q, $z = 0) { $q = 'set'; }; $c(z: 1, q: $w); var_dump($w);
