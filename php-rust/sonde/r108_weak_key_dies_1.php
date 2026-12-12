<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $m[new K] = new Dv("tmp"); echo "after\n"; var_dump(count($m));
