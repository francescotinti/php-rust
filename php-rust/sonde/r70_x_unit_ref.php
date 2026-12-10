<?php
eval('function r(&$x, $inc = 1) { $x += $inc; }'); $v = 1; r(inc: 5, x: $v); echo $v, "\n"; r($v, inc: 2); echo $v, "\n"; $arr = ['k' => 1]; r(x: $arr['k']); echo $arr['k'], "\n";
