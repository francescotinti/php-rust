<?php
class D { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "dtor{$this->n}\n"; } }
function g() { try { yield 1; } finally { echo "not executed\n"; } }
$d = new D(1); $cycle = new D(2); $cycle->n = [2, $cycle]; unset($cycle);
$gen = g(); $gen->current();
$f = new Fiber(function () { try { Fiber::suspend(1); } finally { echo "not executed\n"; } }); $f->start();
register_shutdown_function(function () { echo "shutdown\n"; $x = new D(3); unset($x); echo "after\n"; $GLOBALS['late'] = new D(4); });
function t() { $local = new D(5); @trigger_error('fatal', E_USER_ERROR); }
t();
echo "not executed\n";
