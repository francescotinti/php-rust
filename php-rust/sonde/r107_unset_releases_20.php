<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $d = new Dv("shared"); $a = [1 => $d, 2 => $d]; unset($a[1]); echo "one\n"; unset($a[2]); echo "two\n"; unset($d); echo "three\n";
