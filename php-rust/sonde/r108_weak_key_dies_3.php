<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; function f($m) { $o = new K; $m[$o] = new Dv("local"); echo "in\n"; } f($m); echo "out\n"; var_dump(count($m));
