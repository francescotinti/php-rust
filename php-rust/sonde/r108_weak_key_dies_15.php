<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; for ($i = 0; $i < 3; $i++) { $o = new K; $m[$o] = new Dv("i$i"); } echo "loop done\n"; var_dump(count($m)); unset($o); echo "end\n";
