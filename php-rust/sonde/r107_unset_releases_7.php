<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = [[new Dv("pop")]]; echo "set\n"; array_pop($a); echo "popped\n";
