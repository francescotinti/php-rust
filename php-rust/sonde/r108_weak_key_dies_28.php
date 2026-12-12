<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $a = [new K, new K]; $m[$a[0]] = new Dv("e0"); $m[$a[1]] = new Dv("e1"); unset($a[0]); echo "one\n"; $a = []; echo "two\n";
