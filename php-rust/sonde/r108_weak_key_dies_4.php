<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $o = new Dv("key"); $m[$o] = new Dv("val"); echo "before\n"; unset($o); echo "after\n";
