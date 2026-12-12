<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $o = new K; $m[$o] = new Dv("v"); $x = (function () use ($o) { return 1; }); unset($o); echo "closure holds\n"; unset($x); echo "end\n";
