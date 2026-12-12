<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $o = new K; $m[$o] = 1; unset($o); $n = new K; var_dump(isset($m[$n]), count($m)); $m[$n] = 2; var_dump(count($m), $m[$n]);
