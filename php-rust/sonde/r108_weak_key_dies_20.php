<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} class KP { public $p; } $m = new WeakMap; $o = new KP; $o->p = new Dv("kprop"); $m[$o] = new Dv("val"); echo "before\n"; unset($o); echo "after\n";
