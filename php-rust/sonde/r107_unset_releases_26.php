<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $o = new stdClass; $o->list = [new Dv("p0"), new Dv("p1")]; unset($o->list[0]); echo "first\n"; unset($o->list); echo "all\n";
