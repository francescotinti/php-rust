<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = [new Dv("a0"), new Dv("a1"), new Dv("a2")]; foreach ($a as $k => $v) { unset($a[$k]); echo "u$k\n"; } unset($v); echo "end\n";
