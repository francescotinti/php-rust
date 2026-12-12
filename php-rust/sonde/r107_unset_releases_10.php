<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = ["k" => ["j" => new Dv("2lvl")]]; echo "set\n"; unset($a["k"]["j"]); echo "removed\n";
