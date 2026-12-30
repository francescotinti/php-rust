<?php
class F { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "d{$this->n}\n"; } }
function gen($n) { $o = new F($n); try { yield; } finally { echo "finally$n\n"; } }
function nofin() { try { yield; } catch (Exception $e) { echo "no\n"; } echo "no\n"; }
$x = new F(0); $a = gen(1); $a->rewind(); $b = gen(2); $b->rewind();
$c = gen(3); $c->rewind(); $held = function () use ($c) { }; unset($c);
function st() { static $g; $g = gen(4); $g->rewind(); } st();
$n = nofin(); $n->rewind(); $fresh = gen(5); $done = gen(6); foreach ($done as $v) { }
register_shutdown_function(function () { echo "shutdown\n"; });
echo "end\n";
