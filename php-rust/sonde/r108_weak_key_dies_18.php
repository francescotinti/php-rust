<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $c = clone $m; $o = new K; $v = new Dv("shared"); $m[$o] = $v; $c[$o] = $v; unset($v); echo "before\n"; unset($o); echo "after\n";
