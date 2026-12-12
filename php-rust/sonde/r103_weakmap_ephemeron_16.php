<?php
class K { public $n; function __construct($n = "k") { $this->n = $n; } } class V { public $k; public $o; } class Dk { public $n; public $x; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } $m = new WeakMap; $m[$m] = 1; echo count($m), "\n"; $k = null; echo gc_collect_cycles(), "|", count($m), "|", gc_collect_cycles(), "|", count($m), "\n";
