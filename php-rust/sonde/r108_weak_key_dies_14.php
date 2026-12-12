<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $o = new K; $m[$o] = new Dv("v"); $w = WeakReference::create($o); unset($o); echo "after\n"; var_dump($w->get(), count($m));
