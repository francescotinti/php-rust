<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $d = new Dv("var"); $a = [5 => $d]; unset($d); echo "set\n"; unset($a[5]); echo "removed\n";
