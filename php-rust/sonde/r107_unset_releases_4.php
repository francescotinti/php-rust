<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = [5 => [new Dv("ovw")]]; echo "set\n"; $a[5] = 1; echo "overwritten\n";
