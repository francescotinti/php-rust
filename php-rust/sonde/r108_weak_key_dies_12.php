<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $o = new K; $m[$o] = new Dv("one"); $m[$o] = new Dv("two"); echo "replaced\n"; unset($m[$o]); echo "removed\n";
