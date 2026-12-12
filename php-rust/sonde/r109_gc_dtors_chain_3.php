<?php
class F { public $f; function __destruct() { throw new Error("err"); } } class G { public $f; function __destruct() { throw new RuntimeException("rt"); } } $a = new F; $b = new G; $a->f = $b; $b->f = $a; unset($a, $b); try { gc_collect_cycles(); } catch (Throwable $e) { echo get_class($e), "<-", get_class($e->getPrevious()), "\n"; }
