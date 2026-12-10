<?php
class T { public $n; public $s; function __construct($n) { $this->n = $n; $this->s = $this; } function __destruct() { echo $this->n, "\n"; if ($this->n == 2) throw new Exception("boom"); } } $a = new T(1); $b = new T(2); $c = new T(3); echo "e\n";
