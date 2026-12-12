<?php
class C { public $g; function __destruct() { echo "D\n"; } function gen() { yield; } } $o = new C; $o->g = $o->gen(); $o = null; echo gc_collect_cycles(), "\n"; echo "END\n";
