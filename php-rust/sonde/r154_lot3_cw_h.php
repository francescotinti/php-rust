<?php
class P { function __construct(public ?int $a = null, public int $b = 1, $c = 2, $d) {} } echo "ok\n"; function f($a = 1, ...$rest) {} function g($a = 1, $b, ...$rest) {} function h(int $a = null, ...$r) {} 
