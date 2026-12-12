<?php
class C { function __destruct() { echo "D\n"; } } $g = (function ($c) { $me = yield; yield; })(new C); $g->current(); $g->send($g); $g = null; echo gc_collect_cycles(), "\n"; echo "END\n";
