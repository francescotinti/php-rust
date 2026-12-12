<?php
class C { public $g; function __destruct() { echo "D\n"; } function gen() { yield; } } class N { public $g; function gen() { yield; } } function gen($x = null) { yield; } $g = (function () { $me = yield; yield; })(); $g->current(); $g->send($g); $g = null; echo gc_collect_cycles(), "|", gc_collect_cycles(), "\n";
