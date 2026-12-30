<?php
class D { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "dtor{$this->n}\n"; } }
function g() { try { yield 1; } finally { echo "finally\n"; } }
$d = new D(1); $gen = g(); $gen->current();
register_shutdown_function(function () { echo "shutdown\n"; });
throw new Exception('uncaught');
