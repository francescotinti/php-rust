<?php
function f(false ...$a) { var_dump($a); } f(false,false); try { f(false, 0); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } function g(int|false &$r) { $r = "5"; } $x = 1; g($x); var_dump($x); function gen(): iterable|false { yield 1; } 
