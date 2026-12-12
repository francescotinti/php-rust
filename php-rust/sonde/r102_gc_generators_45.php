<?php
class C { public $g; function __destruct() { echo "D\n"; } } function gen($x) { yield; } $o = new C; $o->g = gen($o); $o->g->current(); $o = null; echo gc_collect_cycles(), "\n"; echo "END\n";
