<?php
class Cy { public $r; public $fx; function __construct($fx) { $this->fx = $fx; $this->r = new stdClass; $this->r->x = $this; } function __destruct() { ($this->fx)(); } } new Cy(function () { echo "a\n"; }); new Cy(function () { echo "b\n"; }); echo gc_collect_cycles(), "|", gc_collect_cycles(), "\n";
