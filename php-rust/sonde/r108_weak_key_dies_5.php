<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $m2 = new WeakMap; $o = new K; $m[$o] = new Dv("a"); $m2[$o] = new Dv("b"); echo "before\n"; unset($o); echo "after\n"; var_dump(count($m), count($m2));
