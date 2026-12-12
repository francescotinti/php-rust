<?php
class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $o = new C; $g = gen($o); $o->g = $g; $g->current(); $g->send($o); unset($o, $g); gc_collect_cycles(); echo "END\n";
