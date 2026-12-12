<?php
class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } class H { static $x; } $a = new C; $a->g = $a; H::$x = $a; $a = null; H::$x = null; gc_collect_cycles(); echo "END\n";
