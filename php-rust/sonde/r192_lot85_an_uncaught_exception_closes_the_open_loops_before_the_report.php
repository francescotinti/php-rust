<?php
class D { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D{$this->n}\n"; } }
function gen() { try { yield new D(1); yield 2; } finally { echo "finally\n"; } }
function f($a, $b) { }
foreach (gen() as $i) { f(new D(5), throw new Exception('top')); }
