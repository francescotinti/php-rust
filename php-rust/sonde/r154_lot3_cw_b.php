<?php
class A {} function f(A $v = null) { var_dump($v); } f(); $c = function (int $v = null) {}; $d = fn(string $s = null) => 1; class M { function m(array $v = null) {} } echo "ok\n";
