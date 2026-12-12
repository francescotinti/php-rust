<?php
class C { public $g; function __destruct() { echo "D\n"; } function gen() { yield; } } class N { public $g; function gen() { yield; } } function gen($x = null) { yield; } class F { public $g; function gen() { try { yield; } finally { echo "fin\n"; } } } $o = new F; $o->g = $o->gen(); $o->g->current(); $o = null; echo gc_collect_cycles(), "|", gc_collect_cycles(), "\n";
