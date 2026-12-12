<?php
class F { public $f; function __destruct() { throw new Exception("foobar"); } } $f1 = new F; $f2 = new F; $f1->f = $f2; $f2->f = $f1; unset($f1, $f2); gc_collect_cycles();
