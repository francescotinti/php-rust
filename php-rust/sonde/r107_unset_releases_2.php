<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = [5 => [1, new Dv("nested2")]]; echo "set\n"; unset($a[5]); echo "removed\n";
