<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new ArrayObject; $m[5] = new Dv("ao"); echo "set\n"; unset($m[5]); echo "removed\n";
