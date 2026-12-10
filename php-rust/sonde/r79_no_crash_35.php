<?php
class T { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo $this->n, "\n"; if ($this->n == 2) exit(3); } } $a = new T(1); $b = new T(2); $c = new T(3); echo "e\n";
