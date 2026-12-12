<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $o = new K; $v = new Dv("held"); $m[$o] = $v; unset($o); echo "after\n"; var_dump(count($m)); unset($v); echo "end\n";
