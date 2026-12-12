<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = [1 => new Dv("x")]; $b = $a; unset($a[1]); echo "cow\n"; unset($b[1]); echo "both\n";
