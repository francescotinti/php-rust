<?php
class C { public $g; function __destruct() { echo "D\n"; } function gen() { yield; } } class N { public $g; function gen() { yield; } } function gen($x = null) { yield; } $o = new N; $o->g = (function () use ($o) { yield from gen($o); })(); $o->g->current(); $o = null; echo gc_collect_cycles(), "|", gc_collect_cycles(), "\n";
