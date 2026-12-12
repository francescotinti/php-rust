<?php
class A { public $o; public $k; function __destruct() { echo "A\n"; } } $a = new A; $a->o = $a; $a->k = new A; $a->k->o = new A; unset($a); echo gc_collect_cycles(), "|", gc_collect_cycles(), "\n";
