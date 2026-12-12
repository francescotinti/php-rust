<?php
class K { public $n; function __construct($n = "k") { $this->n = $n; } } class V { public $k; public $o; } class Dk { public $n; public $x; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } $m = new WeakMap; $k = new Dk("k"); $m[$k] = $k; $k = null; echo gc_collect_cycles(), "|", count($m), "|", gc_collect_cycles(), "|", count($m), "\n";
