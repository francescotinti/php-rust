<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new SplObjectStorage; $k = new K; $m[$k] = new Dv("sos"); echo "set\n"; unset($m[$k]); echo "removed\n";
