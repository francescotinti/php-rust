<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $o = new K; $m[$o] = new Dv("v1"); $m2 = new WeakMap; $m2[$o] = $m; unset($m); echo "map held by map\n"; unset($o); echo "after\n";
