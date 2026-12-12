<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $o = new K; $m[$o] = new Dv("v"); foreach ($m as $k => $v) { unset($o, $k); echo "in loop\n"; } echo "after loop\n"; unset($v); echo "end\n";
