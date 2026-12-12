<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $o = new K; $m[$o] = 1; $id = spl_object_id($o); unset($o); $n = new K; var_dump(spl_object_id($n) === $id, count($m), isset($m[$n]));
