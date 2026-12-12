<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $a = new K; $b = new K; $m[$a] = $b; $m[$b] = new Dv("chain"); unset($b); echo "b unset\n"; unset($a); echo "a unset\n"; var_dump(count($m));
