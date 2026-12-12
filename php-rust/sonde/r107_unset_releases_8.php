<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $o = new stdClass; $o->p = [5 => [new Dv("prop")]]; echo "set\n"; unset($o->p[5]); echo "removed\n";
