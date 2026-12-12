<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $p = new stdClass; $p->k = new K; $m[$p->k] = new Dv("prop"); echo "before\n"; $p->k = null; echo "after\n"; var_dump(count($m));
