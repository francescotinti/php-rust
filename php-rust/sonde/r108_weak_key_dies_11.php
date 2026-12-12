<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $o = new K; $m[$o] = new Dv("v"); echo "before\n"; unset($m); echo "map gone\n"; unset($o); echo "end\n";
