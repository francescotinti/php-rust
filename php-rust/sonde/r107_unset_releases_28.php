<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = [1 => 5, 2 => "s", 3 => [1, 2]]; unset($a[1], $a[2], $a[3], $a[9]); var_dump($a);
