<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} class KD { public $p; function __destruct() { echo "KD\n"; } } $m = new WeakMap; $o = new KD; $o->p = new Dv("kprop"); $m[$o] = new Dv("val"); echo "before\n"; unset($o); echo "after\n";
