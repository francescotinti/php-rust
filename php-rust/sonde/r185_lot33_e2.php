<?php
function f(string|false $a = false, int|false $b = false, ?false $c = null) { var_dump($a,$b,$c); } f(); f("x", 3, false); try { f(c: true); } catch (TypeError $e) { echo $e->getMessage(); }
