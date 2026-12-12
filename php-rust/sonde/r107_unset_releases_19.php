<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} function g() { $a = []; $a[5] = new Dv("infn"); echo "set\n"; unset($a[5]); echo "removed\n"; } g(); echo "out\n";
