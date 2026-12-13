<?php
function f(float $a = 1, ?float $b = 2, int|float $c = 3) { var_dump($a, $b, $c); } f();
