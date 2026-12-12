<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = [1 => new Dv("r")]; $r = &$a[1]; unset($a[1]); echo "ref holds\n"; unset($r); echo "freed\n";
