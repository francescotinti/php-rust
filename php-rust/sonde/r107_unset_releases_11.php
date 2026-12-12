<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = [5 => [new Dv("shift")]]; echo "set\n"; array_shift($a); echo "shifted\n";
