<?php
class C { function __destruct() { echo "D\n"; } } $o = new C; $o->g = (function () use ($o) { yield; })(); $o->g->current(); $o = null; echo gc_collect_cycles(), "\n"; echo "END\n";
