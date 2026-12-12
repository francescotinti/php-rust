<?php
class C { public $g; function __destruct() { echo "D\n"; } function gen() { yield; } } class N { public $g; function gen() { yield; } } function gen($x = null) { yield; } function sg() { $me = yield; yield; } $g = sg(); $g->current(); $g->send($g); $g = null; echo gc_collect_cycles(), "|", gc_collect_cycles(), "\n";
