<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = [5 => [new Dv("x")]]; function f(&$a) { unset($a[5]); echo "in f\n"; } f($a); echo "out\n";
