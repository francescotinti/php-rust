<?php
class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $o = new C; $o->g = gen($o); $k = [1 => $o->g]; $o->g->current(); $o = null; unset($k[1]); gc_collect_cycles(); echo "END\n";
