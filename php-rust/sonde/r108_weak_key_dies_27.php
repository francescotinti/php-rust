<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; function mk($m) { $k = new K; $m[$k] = new Dv("ret"); return $k; } $k = mk($m); echo "alive\n"; var_dump(count($m)); $k = new K; echo "replaced\n"; var_dump(count($m));
