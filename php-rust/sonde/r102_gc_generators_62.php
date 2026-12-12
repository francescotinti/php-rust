<?php
class C { public $g; function __destruct() { echo "D\n"; } function gen() { yield; } } class N { public $g; function gen() { yield; } } function gen($x = null) { yield; } $a = new stdClass; $b = new stdClass; $a->b = $b; $b->a = $a; $a->f = (function () { yield 2; })(); $a = $b = null; echo gc_collect_cycles(), "|", gc_collect_cycles(), "\n";
