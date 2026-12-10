<?php
function r(&$x, $inc = 1) { $x += $inc; } $v = 1; $f = 'r'; $c = function(&$x, $inc = 1) { $x += $inc; }; $f($v, ...['inc' => 4]); echo $v, "\n"; $c($v, ...['inc' => 4]); echo $v, "\n";
