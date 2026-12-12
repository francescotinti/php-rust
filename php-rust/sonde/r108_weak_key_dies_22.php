<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $p = new stdClass; $p->k = new K; $p->z = new Dv("sibling"); $m[$p->k] = new Dv("val"); echo "before\n"; unset($p); echo "after\n";
