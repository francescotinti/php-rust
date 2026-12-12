<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = []; $a[5] = new Dv("assigned"); echo "set\n"; unset($a[5]); echo "removed\n"; echo "more\n"; $x = 1; echo "end\n";
