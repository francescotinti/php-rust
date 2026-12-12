<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = [5 => [new Dv("splice")]]; echo "set\n"; array_splice($a, 0, 1); echo "spliced\n";
