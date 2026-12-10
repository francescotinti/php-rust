<?php
function r(&$x, $inc = 1) { $x += $inc; } $v = 1; $f = 'r'; $c = function(&$x, $inc = 1) { $x += $inc; }; $f(x: $v); echo $v, "\n"; $c(x: $v); echo $v, "\n";
