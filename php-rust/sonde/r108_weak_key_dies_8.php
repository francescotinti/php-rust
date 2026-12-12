<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $o = new K; $m[$o] = new Dv("v"); $h = [$o]; unset($o); echo "still held\n"; var_dump(count($m)); $h = []; echo "released\n"; var_dump(count($m));
